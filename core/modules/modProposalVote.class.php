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
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

/**
 * \defgroup   proposalvote Module ProposalVote
 * \brief      ProposalVote module descriptor.
 *
 * \file       core/modules/modProposalVote.class.php
 * \ingroup    proposalvote
 * \brief      Description and activation file for module ProposalVote
 */
include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Description and activation class for module ProposalVote
 */
class modProposalVote extends DolibarrModules
{
	/**
	 * Constructor. Define names, constants, directories, boxes, permissions
	 *
	 * @param DoliDB $db Database handler
	 */
	public function __construct($db)
	{
		global $langs, $conf;
		$this->db = $db;

		// Module ID - MUST BE UNIQUE
		$this->numero = 8100000;

		// Module key (must be unique)
		$this->rights_class = 'proposalvote';

		// Module family
		$this->family = "crm";

		// Module name
		$this->name = preg_replace('/^mod/i', '', get_class($this));

		// Module constant name
		$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);

		// Module description (shown in modules list)
		$this->description = "Voting functionality for proposals - Users can approve or reject proposals";
		$this->descriptionlong = "ProposalVote allows users with appropriate permissions to vote on proposals (approve/reject). "
			."Proposal authors can see all votes, while other users only see their own vote.";

		// Module version
		$this->version = '1.0.1';

		// Module editor
		$this->editor_name = 'Kim Wittkowski IT';
		$this->editor_url = 'https://wittkowski-it.de';

		// Module icon
		$this->picto = 'proposalvote@proposalvote';

		// Module config page
		$this->config_page_url = array("setup.php@proposalvote");

		// Dependencies
		$this->hidden = false;
		$this->depends = array('modPropale'); // Requires Proposal module (class name)
		$this->requiredby = array();
		$this->conflictwith = array();

		// Language files
		$this->langfiles = array("proposalvote@proposalvote");

		// Constants
		$this->const = array();

		// Boxes (dashboard widgets)
		$this->boxes = array();

		// Permissions
		$this->rights = array();
		$r = 0;

		// Permission: Read votes
		$r++;
		$this->rights[$r][0] = $this->numero + $r;
		$this->rights[$r][1] = 'Read proposal votes';
		$this->rights[$r][3] = 0;
		$this->rights[$r][4] = 'read';
		$this->rights[$r][5] = '';

		// Permission: Vote on proposals (create/update own vote)
		$r++;
		$this->rights[$r][0] = $this->numero + $r;
		$this->rights[$r][1] = 'Vote on proposals (approve/reject)';
		$this->rights[$r][3] = 0;
		$this->rights[$r][4] = 'write';
		$this->rights[$r][5] = '';

		// Permission: View all votes (for proposal authors)
		$r++;
		$this->rights[$r][0] = $this->numero + $r;
		$this->rights[$r][1] = 'View all votes on proposals';
		$this->rights[$r][3] = 0;
		$this->rights[$r][4] = 'viewall';
		$this->rights[$r][5] = '';

		// Menus
		$this->menu = array();

		// Tabs
		$this->tabs = array();
		
		// Add VOTE tab to proposal view
		// Format: 'objecttype:+tabname:Title:langfile@module:$user->hasRight("module", "permission"):/path/to/page.php?id=__ID__'
		$this->tabs[] = array(
			'data' => 'propal:+vote:Vote@proposalvote:$user->hasRight("proposalvote", "read"):/custom/proposalvote/proposalvote_tab.php?id=__ID__'
		);

		// Dictionaries
		$this->dictionaries = array();

		// Cronjobs
		$this->cronjobs = array();
	}

	/**
	 * Function called when module is enabled.
	 * The init function add constants, boxes, permissions and menus
	 * (defined in constructor) into Dolibarr database.
	 * It also creates data directories
	 *
	 * @param string $options Options when enabling module ('', 'noboxes')
	 * @return int 1 if OK, 0 if KO
	 */
	public function init($options = '')
	{
		global $conf, $langs;

		// Load sql files
		$result = $this->_load_tables('/proposalvote/sql/');
		if ($result < 0) {
			return -1;
		}

		// Create extrafields if not exist
		include_once DOL_DOCUMENT_ROOT.'/core/class/extrafields.class.php';
		$extrafields = new ExtraFields($this->db);

		// No additional SQL needed, use empty array
		$sql = array();
		return $this->_init($sql, $options);
	}

	/**
	 * Function called when module is disabled.
	 * Remove from database constants, boxes and permissions from Dolibarr database.
	 * Data directories are not deleted
	 *
	 * @param string $options Options when disabling module ('', 'noboxes')
	 * @return int 1 if OK, 0 if KO
	 */
	public function remove($options = '')
	{
		$sql = array();
		return $this->_remove($sql, $options);
	}
}
