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
 * \file       admin/setup.php
 * \ingroup    proposalvote
 * \brief      ProposalVote module setup page
 */

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists("../../main.inc.php")) {
	$res = @include "../../main.inc.php";
}
if (!$res && file_exists("../../../main.inc.php")) {
	$res = @include "../../../main.inc.php";
}
if (!$res) {
	die("Main include failed");
}

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';

// Translations
$langs->loadLangs(array("admin", "proposalvote@proposalvote"));

// Access control
if (!$user->admin) {
	accessforbidden();
}

// Parameters
$action = GETPOST('action', 'alpha');

/*
 * Actions
 */

// No specific actions yet - module has no settings

/*
 * View
 */

$page_name = "ProposalVoteSetup";
llxHeader('', $langs->trans($page_name));

// Subheader
$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans("BackToModuleList").'</a>';
print load_fiche_titre($langs->trans($page_name), $linkback, 'title_setup');

// Configuration header
$head = array();
$h = 0;

$head[$h][0] = DOL_URL_ROOT.'/custom/proposalvote/admin/setup.php';
$head[$h][1] = $langs->trans("Settings");
$head[$h][2] = 'settings';
$h++;

print dol_get_fiche_head($head, 'settings', '', -1, '');

print '<div class="div-table-responsive-no-min">';
print '<table class="noborder centpercent">';
print '<tr class="liste_titre">';
print '<td>'.$langs->trans("Parameter").'</td>';
print '<td>'.$langs->trans("Value").'</td>';
print '</tr>';

// Module version
print '<tr class="oddeven">';
print '<td>'.$langs->trans("Version").'</td>';
print '<td>1.0.0</td>';
print '</tr>';

// Module info
print '<tr class="oddeven">';
print '<td>'.$langs->trans("Description").'</td>';
print '<td>'.$langs->trans("Module8100000Desc").'</td>';
print '</tr>';

print '</table>';
print '</div>';

print dol_get_fiche_end();

print '<br>';
print '<div class="info">';
print '<strong>'.$langs->trans("ProposalVote").'</strong><br>';
print $langs->trans("Module8100000Desc").'<br><br>';
print '<strong>'.$langs->trans("HowToUse").':</strong><br>';
print '1. '.$langs->trans("Assign permissions to users").' (Setup - Users - Rights)<br>';
print '2. '.$langs->trans("Users can vote on proposals via the VOTE tab").'<br>';
print '3. '.$langs->trans("Proposal authors can see all votes").'<br>';
print '</div>';

// End of page
llxFooter();
$db->close();
