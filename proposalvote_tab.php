<?php
/* Copyright (C) 2025 Kim Wittkowski <kim@wittkowski-it.de>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 */

/**
 * \file       proposalvote_tab.php
 * \ingroup    proposalvote
 * \brief      Vote tab on proposal card
 */

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../main.inc.php")) {
	$res = @include "../main.inc.php";
}
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res) {
	die("Main include failed");
}

require_once DOL_DOCUMENT_ROOT.'/comm/propal/class/propal.class.php';
require_once DOL_DOCUMENT_ROOT.'/core/lib/propal.lib.php';
require_once __DIR__.'/class/proposalvote.class.php';

// Load translations
$langs->loadLangs(array("propal", "proposalvote@proposalvote"));

// Get parameters
$id = GETPOST('id', 'int');
$action = GETPOST('action', 'alpha');
$vote_status = GETPOST('vote_status', 'int');
$vote_comment = GETPOST('vote_comment', 'restricthtml');

// Security check - Module enabled
if (empty($conf->proposalvote->enabled)) {
	accessforbidden("Module not enabled");
}

// Security check - Permission to read votes
if (!$user->hasRight('proposalvote', 'read')) {
	accessforbidden();
}

// Load proposal object
$object = new Propal($db);
if ($id > 0) {
	$result = $object->fetch($id);
	if ($result < 0) {
		setEventMessages($langs->transnoentities("ErrorProposalNotFound"), null, 'errors');
		accessforbidden();
	}
	$object->fetch_thirdparty();
}

// Initialize vote object
$vote = new ProposalVote($db);

// Check if user is the proposal owner/author
$is_owner = false;
if ($object->user_author_id == $user->id) {
	$is_owner = true;
}

// Check if user has already voted
$existing_vote_id = $vote->hasUserVoted($id, $user->id);
$has_voted = ($existing_vote_id > 0);

/*
 * Actions
 */

if ($action == 'save_vote' && $user->hasRight('proposalvote', 'write')) {
	
	// Validate vote status
	if (!isset($vote_status) || ($vote_status != 0 && $vote_status != 1)) {
		setEventMessages($langs->transnoentities("ErrorSavingVote"), null, 'errors');
	} else {
		$vote->fk_propal = $id;
		$vote->fk_user = $user->id;
		$vote->vote_status = $vote_status;
		$vote->vote_comment = $vote_comment;
		
		if ($has_voted) {
			// Update existing vote
			$vote->fetch(0, $id, $user->id);
			$result = $vote->update($user);
			if ($result > 0) {
				setEventMessages($langs->transnoentities("VoteSuccessfullyUpdated"), null, 'mesgs');
				$has_voted = true;
				$existing_vote_id = $vote->id;
			} else {
				setEventMessages($vote->error, $vote->errors, 'errors');
			}
		} else {
			// Create new vote
			$result = $vote->create($user);
			if ($result > 0) {
				setEventMessages($langs->transnoentities("VoteSuccessfullySaved"), null, 'mesgs');
				$has_voted = true;
				$existing_vote_id = $result;
			} else {
				setEventMessages($vote->error, $vote->errors, 'errors');
			}
		}
		
		// Refresh vote status after save
		if ($has_voted) {
			$vote->fetch($existing_vote_id);
		}
	}
	
	$action = '';
}

/*
 * View
 */

$form = new Form($db);

$title = $object->ref." - ".$langs->trans('Vote');
$help_url = '';

llxHeader('', $title, $help_url);

// Prepare proposal head
$head = propal_prepare_head($object);

print dol_get_fiche_head($head, 'vote', $langs->trans("Proposal"), -1, 'propal');

// Proposal card header
$linkback = '<a href="'.DOL_URL_ROOT.'/comm/propal/list.php?restore_lastsearch_values=1">'.$langs->trans("BackToList").'</a>';

$morehtmlref = '<div class="refidno">';
// Ref customer
$morehtmlref .= $form->editfieldkey("RefCustomer", 'ref_client', $object->ref_client, $object, 0, 'string', '', 0, 1);
$morehtmlref .= $form->editfieldval("RefCustomer", 'ref_client', $object->ref_client, $object, 0, 'string', '', null, null, '', 1);
// Thirdparty
$morehtmlref .= '<br>'.$object->thirdparty->getNomUrl(1);
// Project
if (isModEnabled('project')) {
	$morehtmlref .= '<br>';
	if ($user->hasRight('propal', 'creer')) {
		if ($action != 'classify') {
			$morehtmlref .= '<a class="editfielda" href="'.$_SERVER['PHP_SELF'].'?action=classify&token='.newToken().'&id='.$object->id.'">'.img_edit($langs->transnoentitiesnoconv('SetProject')).'</a> ';
		}
		$morehtmlref .= $langs->trans('Project').': ';
		if ($action == 'classify') {
			$morehtmlref .= $form->form_project($_SERVER['PHP_SELF'].'?id='.$object->id, $object->socid, $object->fk_project, 'projectid', 0, 0, 0, 1, '', 'maxwidth300');
		} else {
			$morehtmlref .= $form->form_project($_SERVER['PHP_SELF'].'?id='.$object->id, $object->socid, $object->fk_project, 'none', 0, 0, 0, 1, '', 'maxwidth300');
		}
	} else {
		if (!empty($object->fk_project)) {
			$proj = new Project($db);
			$proj->fetch($object->fk_project);
			$morehtmlref .= $proj->getNomUrl(1);
			if ($proj->title) {
				$morehtmlref .= '<span class="opacitymedium"> - '.dol_escape_htmltag($proj->title).'</span>';
			}
		}
	}
}
$morehtmlref .= '</div>';

dol_banner_tab($object, 'ref', $linkback, 1, 'ref', 'ref', $morehtmlref);

print '<div class="fichecenter">';
print '<div class="underbanner clearboth"></div>';

// Vote Statistics (always visible if votes exist)
$stats = $vote->getVoteStatistics($id);
if ($stats && $stats['total_votes'] > 0) {
	// Calculate percentages
	$approved_percent = round(($stats['approved'] / $stats['total_votes']) * 100, 1);
	$rejected_percent = round(($stats['rejected'] / $stats['total_votes']) * 100, 1);
	
	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th colspan="2">'.$langs->trans("VoteStatistics").'</th>';
	print '</tr>';
	
	print '<tr class="oddeven">';
	print '<td width="30%">'.$langs->trans("TotalVotes").'</td>';
	print '<td><strong>'.$stats['total_votes'].'</strong></td>';
	print '</tr>';
	
	// Bar chart row
	print '<tr class="oddeven">';
	print '<td colspan="2">';
	
	// Bar chart container
	print '<div style="margin: 10px 0;">';
	
	// Legend
	print '<div style="display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px;">';
	print '<div>';
	print img_picto('', 'tick', 'class="pictofixedwidth"').' ';
	print '<strong>'.$langs->trans("Approved").':</strong> '.$stats['approved'].' ('.$approved_percent.'%)';
	print '</div>';
	print '<div>';
	print img_picto('', 'cross', 'class="pictofixedwidth"').' ';
	print '<strong>'.$langs->trans("Rejected").':</strong> '.$stats['rejected'].' ('.$rejected_percent.'%)';
	print '</div>';
	print '</div>';
	
	// Progress bar
	print '<div style="width: 100%; height: 30px; background-color: #f0f0f0; border-radius: 4px; overflow: hidden; display: flex; border: 1px solid #ddd;">';
	
	// Approved segment (Signed color - turquoise/cyan)
	if ($approved_percent > 0) {
		print '<div style="width: '.$approved_percent.'%; background: linear-gradient(to bottom, #17a2b8 0%, #138496 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; transition: all 0.3s;" title="'.$langs->trans("Approved").': '.$stats['approved'].' ('.$approved_percent.'%)">';
		if ($approved_percent >= 15) {
			print $approved_percent.'%';
		}
		print '</div>';
	}
	
	// Rejected segment (Open color - orange)
	if ($rejected_percent > 0) {
		print '<div style="width: '.$rejected_percent.'%; background: linear-gradient(to bottom, #f0ad4e 0%, #ec971f 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 12px; transition: all 0.3s;" title="'.$langs->trans("Rejected").': '.$stats['rejected'].' ('.$rejected_percent.'%)">';
		if ($rejected_percent >= 15) {
			print $rejected_percent.'%';
		}
		print '</div>';
	}
	
	print '</div>'; // end progress bar
	print '</div>'; // end container
	
	print '</td>';
	print '</tr>';
	
	print '</table>';
	print '</div>';
	print '<br>';
}

// User's own vote section (if user can vote)
if ($user->hasRight('proposalvote', 'write')) {
	print '<form method="POST" action="'.$_SERVER["PHP_SELF"].'?id='.$id.'">';
	print '<input type="hidden" name="token" value="'.newToken().'">';
	print '<input type="hidden" name="action" value="save_vote">';
	
	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th colspan="2">'.$langs->trans("YourVote").'</th>';
	print '</tr>';
	
	// Display existing vote if user has already voted
	if ($has_voted && $existing_vote_id > 0) {
		$vote->fetch($existing_vote_id);
		
		print '<tr class="oddeven">';
		print '<td width="30%">'.$langs->trans("VoteStatus").'</td>';
		print '<td>';
		if ($vote->vote_status == 1) {
			print dolGetBadge($langs->trans("StatusApproved"), '', 'status4', 'dot');
		} else {
			print dolGetBadge($langs->trans("StatusRejected"), '', 'status8', 'dot');
		}
		print '</td>';
		print '</tr>';
		
		if (!empty($vote->vote_comment)) {
			print '<tr class="oddeven">';
			print '<td>'.$langs->trans("VoteComment").'</td>';
			print '<td>'.nl2br(dol_escape_htmltag($vote->vote_comment)).'</td>';
			print '</tr>';
		}
		
		print '<tr class="oddeven">';
		print '<td>'.$langs->trans("VoteDate").'</td>';
		print '<td>'.dol_print_date($vote->vote_date, 'dayhour').'</td>';
		print '</tr>';
	}
	
	// Vote form
	print '<tr class="oddeven">';
	print '<td>'.$langs->trans("VoteStatus").' <span class="fieldrequired">*</span></td>';
	print '<td>';
	print '<input type="radio" name="vote_status" id="vote_approve" value="1" '.($has_voted && $vote->vote_status == 1 ? 'checked' : '').'> ';
	print '<label for="vote_approve">'.img_picto('', 'tick', 'class="pictofixedwidth"').' '.$langs->trans("VoteApprove").'</label>';
	print ' &nbsp;&nbsp; ';
	print '<input type="radio" name="vote_status" id="vote_reject" value="0" '.($has_voted && $vote->vote_status == 0 ? 'checked' : '').'> ';
	print '<label for="vote_reject">'.img_picto('', 'cross', 'class="pictofixedwidth"').' '.$langs->trans("VoteReject").'</label>';
	print '</td>';
	print '</tr>';
	
	print '<tr class="oddeven">';
	print '<td valign="top">'.$langs->trans("VoteComment").'</td>';
	print '<td>';
	print '<textarea name="vote_comment" class="flat minwidth300" rows="3">'.($has_voted ? dol_escape_htmltag($vote->vote_comment) : '').'</textarea>';
	print '</td>';
	print '</tr>';
	
	print '</table>';
	print '</div>';
	
	print '<div class="center" style="margin-top: 10px;">';
	print '<input type="submit" class="button" value="'.($has_voted ? $langs->trans("ChangeVote") : $langs->trans("SaveVote")).'">';
	print '</div>';
	
	print '</form>';
}

print '<br>';

// All votes list (only for proposal owner or users with viewall permission)
if ($is_owner || $user->hasRight('proposalvote', 'viewall')) {
	$all_votes = $vote->fetchAllByProposal($id);
	
	print '<div class="div-table-responsive-no-min">';
	print '<table class="noborder centpercent">';
	print '<tr class="liste_titre">';
	print '<th colspan="4">'.$langs->trans("AllVotes").'</th>';
	print '</tr>';
	
	if (!empty($all_votes) && is_array($all_votes)) {
		print '<tr class="liste_titre">';
		print '<th>'.$langs->trans("User").'</th>';
		print '<th>'.$langs->trans("VoteStatus").'</th>';
		print '<th>'.$langs->trans("VoteComment").'</th>';
		print '<th class="right">'.$langs->trans("VotedOn").'</th>';
		print '</tr>';
		
		foreach ($all_votes as $v) {
			print '<tr class="oddeven">';
			
			// User
			print '<td>';
			$user_name = dolGetFirstLastname($v['user_firstname'], $v['user_lastname']);
			if (empty($user_name)) {
				$user_name = $v['user_login'];
			}
			print $user_name;
			print '</td>';
			
			// Status
			print '<td>';
			if ($v['vote_status'] == 1) {
				print dolGetBadge($langs->trans("StatusApproved"), '', 'status4', 'dot');
			} else {
				print dolGetBadge($langs->trans("StatusRejected"), '', 'status8', 'dot');
			}
			print '</td>';
			
			// Comment
			print '<td>';
			if (!empty($v['vote_comment'])) {
				print dol_escape_htmltag($v['vote_comment']);
			} else {
				print '<span class="opacitymedium">-</span>';
			}
			print '</td>';
			
			// Date
			print '<td class="right">';
			print dol_print_date($v['vote_date'], 'dayhour');
			print '</td>';
			
			print '</tr>';
		}
	} else {
		print '<tr class="oddeven">';
		print '<td colspan="4" class="opacitymedium center">'.$langs->trans("NoVotesYet").'</td>';
		print '</tr>';
	}
	
	print '</table>';
	print '</div>';
}

print '</div>';

print dol_get_fiche_end();

// End of page
llxFooter();
$db->close();
