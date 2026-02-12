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
 * \file       class/proposalvote.class.php
 * \ingroup    proposalvote
 * \brief      Class file for proposal votes
 */

require_once DOL_DOCUMENT_ROOT.'/core/class/commonobject.class.php';

/**
 * Class for ProposalVote
 */
class ProposalVote extends CommonObject
{
	/**
	 * @var string ID to identify managed object
	 */
	public $element = 'proposalvote';

	/**
	 * @var string Name of table without prefix where object is stored
	 */
	public $table_element = 'proposalvote';

	/**
	 * @var int ID
	 */
	public $id;

	/**
	 * @var int Proposal ID
	 */
	public $fk_propal;

	/**
	 * @var int User ID who voted
	 */
	public $fk_user;

	/**
	 * @var int Vote status (0=reject, 1=approve)
	 */
	public $vote_status;

	/**
	 * @var string Vote comment (optional)
	 */
	public $vote_comment;

	/**
	 * @var int Vote date (timestamp)
	 */
	public $vote_date;

	/**
	 * @var int Modification timestamp
	 */
	public $tms;

	/**
	 * Constructor
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct(DoliDB $db)
	{
		$this->db = $db;
	}

	/**
	 * Create vote in database
	 *
	 * @param User $user User who creates
	 * @param int $notrigger 0=launch triggers, 1=disable triggers
	 * @return int <0 if KO, ID of created object if OK
	 */
	public function create(User $user, $notrigger = 0)
	{
		global $conf;

		$error = 0;

		// Clean parameters
		$this->fk_propal = (int) $this->fk_propal;
		$this->fk_user = (int) $this->fk_user;
		$this->vote_status = (int) $this->vote_status;
		if (isset($this->vote_comment)) {
			$this->vote_comment = trim($this->vote_comment);
		}

		// Check required fields
		if (empty($this->fk_propal)) {
			$this->error = 'ErrorFieldRequired: fk_propal';
			return -1;
		}
		if (empty($this->fk_user)) {
			$this->error = 'ErrorFieldRequired: fk_user';
			return -1;
		}

		// Set vote date if not set
		if (empty($this->vote_date)) {
			$this->vote_date = dol_now();
		}

		// Insert request
		$sql = "INSERT INTO ".MAIN_DB_PREFIX.$this->table_element." (";
		$sql .= " fk_propal,";
		$sql .= " fk_user,";
		$sql .= " vote_status,";
		$sql .= " vote_comment,";
		$sql .= " vote_date";
		$sql .= ") VALUES (";
		$sql .= " ".(int) $this->fk_propal.",";
		$sql .= " ".(int) $this->fk_user.",";
		$sql .= " ".(int) $this->vote_status.",";
		$sql .= " ".($this->vote_comment ? "'".$this->db->escape($this->vote_comment)."'" : "NULL").",";
		$sql .= " '".$this->db->idate($this->vote_date)."'";
		$sql .= ")";

		$this->db->begin();

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$error++;
			$this->errors[] = "Error ".$this->db->lasterror();
		}

		if (!$error) {
			$this->id = $this->db->last_insert_id(MAIN_DB_PREFIX.$this->table_element);
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(__METHOD__." ".$errmsg, LOG_ERR);
				$this->error .= ($this->error ? ', '.$errmsg : $errmsg);
			}
			$this->db->rollback();
			return -1 * $error;
		} else {
			$this->db->commit();
			return $this->id;
		}
	}

	/**
	 * Load object in memory from database
	 *
	 * @param int $id ID
	 * @param int $fk_propal Proposal ID
	 * @param int $fk_user User ID
	 * @return int <0 if KO, 0 if not found, >0 if OK
	 */
	public function fetch($id = 0, $fk_propal = 0, $fk_user = 0)
	{
		$sql = "SELECT";
		$sql .= " t.rowid,";
		$sql .= " t.fk_propal,";
		$sql .= " t.fk_user,";
		$sql .= " t.vote_status,";
		$sql .= " t.vote_comment,";
		$sql .= " t.vote_date,";
		$sql .= " t.tms";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as t";
		
		if ($id > 0) {
			$sql .= " WHERE t.rowid = ".(int) $id;
		} elseif ($fk_propal > 0 && $fk_user > 0) {
			$sql .= " WHERE t.fk_propal = ".(int) $fk_propal;
			$sql .= " AND t.fk_user = ".(int) $fk_user;
		} else {
			$this->error = 'ErrorBadParameters';
			return -1;
		}

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if ($resql) {
			$numrows = $this->db->num_rows($resql);
			if ($numrows) {
				$obj = $this->db->fetch_object($resql);

				$this->id = $obj->rowid;
				$this->fk_propal = $obj->fk_propal;
				$this->fk_user = $obj->fk_user;
				$this->vote_status = $obj->vote_status;
				$this->vote_comment = $obj->vote_comment;
				$this->vote_date = $this->db->jdate($obj->vote_date);
				$this->tms = $this->db->jdate($obj->tms);
			}
			$this->db->free($resql);

			return $numrows;
		} else {
			$this->error = "Error ".$this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Update vote in database
	 *
	 * @param User $user User who modifies
	 * @param int $notrigger 0=launch triggers, 1=disable triggers
	 * @return int <0 if KO, >0 if OK
	 */
	public function update(User $user, $notrigger = 0)
	{
		$error = 0;

		// Clean parameters
		if (isset($this->vote_status)) {
			$this->vote_status = (int) $this->vote_status;
		}
		if (isset($this->vote_comment)) {
			$this->vote_comment = trim($this->vote_comment);
		}

		// Update vote date
		$this->vote_date = dol_now();

		// Update request
		$sql = "UPDATE ".MAIN_DB_PREFIX.$this->table_element." SET";
		$sql .= " vote_status = ".(int) $this->vote_status.",";
		$sql .= " vote_comment = ".($this->vote_comment ? "'".$this->db->escape($this->vote_comment)."'" : "NULL").",";
		$sql .= " vote_date = '".$this->db->idate($this->vote_date)."'";
		$sql .= " WHERE rowid = ".(int) $this->id;

		$this->db->begin();

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$error++;
			$this->errors[] = "Error ".$this->db->lasterror();
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(__METHOD__." ".$errmsg, LOG_ERR);
				$this->error .= ($this->error ? ', '.$errmsg : $errmsg);
			}
			$this->db->rollback();
			return -1 * $error;
		} else {
			$this->db->commit();
			return 1;
		}
	}

	/**
	 * Delete vote from database
	 *
	 * @param User $user User who deletes
	 * @param int $notrigger 0=launch triggers, 1=disable triggers
	 * @return int <0 if KO, >0 if OK
	 */
	public function delete(User $user, $notrigger = 0)
	{
		$error = 0;

		$this->db->begin();

		$sql = "DELETE FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE rowid = ".(int) $this->id;

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if (!$resql) {
			$error++;
			$this->errors[] = "Error ".$this->db->lasterror();
		}

		// Commit or rollback
		if ($error) {
			foreach ($this->errors as $errmsg) {
				dol_syslog(__METHOD__." ".$errmsg, LOG_ERR);
				$this->error .= ($this->error ? ', '.$errmsg : $errmsg);
			}
			$this->db->rollback();
			return -1 * $error;
		} else {
			$this->db->commit();
			return 1;
		}
	}

	/**
	 * Get all votes for a proposal
	 *
	 * @param int $fk_propal Proposal ID
	 * @return array|int Array of votes if OK, <0 if KO
	 */
	public function fetchAllByProposal($fk_propal)
	{
		$votes = array();

		$sql = "SELECT v.rowid, v.fk_propal, v.fk_user, v.vote_status, v.vote_comment, v.vote_date,";
		$sql .= " u.login, u.lastname, u.firstname";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element." as v";
		$sql .= " LEFT JOIN ".MAIN_DB_PREFIX."user as u ON v.fk_user = u.rowid";
		$sql .= " WHERE v.fk_propal = ".(int) $fk_propal;
		$sql .= " ORDER BY v.vote_date DESC";

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$votes[] = array(
					'rowid' => $obj->rowid,
					'fk_propal' => $obj->fk_propal,
					'fk_user' => $obj->fk_user,
					'vote_status' => $obj->vote_status,
					'vote_comment' => $obj->vote_comment,
					'vote_date' => $this->db->jdate($obj->vote_date),
					'user_login' => $obj->login,
					'user_lastname' => $obj->lastname,
					'user_firstname' => $obj->firstname
				);
				$i++;
			}
			$this->db->free($resql);
			return $votes;
		} else {
			$this->error = "Error ".$this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Check if user has already voted on a proposal
	 *
	 * @param int $fk_propal Proposal ID
	 * @param int $fk_user User ID
	 * @return int 0=not voted, >0=voted (returns vote ID), <0 if error
	 */
	public function hasUserVoted($fk_propal, $fk_user)
	{
		$sql = "SELECT rowid FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE fk_propal = ".(int) $fk_propal;
		$sql .= " AND fk_user = ".(int) $fk_user;

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			if ($num > 0) {
				$obj = $this->db->fetch_object($resql);
				$this->db->free($resql);
				return (int) $obj->rowid;
			}
			$this->db->free($resql);
			return 0;
		} else {
			$this->error = "Error ".$this->db->lasterror();
			return -1;
		}
	}

	/**
	 * Get vote statistics for a proposal
	 *
	 * @param int $fk_propal Proposal ID
	 * @return array|int Array with statistics if OK, <0 if KO
	 */
	public function getVoteStatistics($fk_propal)
	{
		$stats = array(
			'total_votes' => 0,
			'approved' => 0,
			'rejected' => 0
		);

		$sql = "SELECT vote_status, COUNT(*) as count";
		$sql .= " FROM ".MAIN_DB_PREFIX.$this->table_element;
		$sql .= " WHERE fk_propal = ".(int) $fk_propal;
		$sql .= " GROUP BY vote_status";

		dol_syslog(__METHOD__, LOG_DEBUG);
		$resql = $this->db->query($sql);
		if ($resql) {
			$num = $this->db->num_rows($resql);
			$i = 0;
			while ($i < $num) {
				$obj = $this->db->fetch_object($resql);
				$stats['total_votes'] += $obj->count;
				if ($obj->vote_status == 1) {
					$stats['approved'] = $obj->count;
				} else {
					$stats['rejected'] = $obj->count;
				}
				$i++;
			}
			$this->db->free($resql);
			return $stats;
		} else {
			$this->error = "Error ".$this->db->lasterror();
			return -1;
		}
	}
}
