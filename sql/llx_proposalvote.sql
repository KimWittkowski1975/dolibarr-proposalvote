-- Copyright (C) 2025 Kim Wittkowski <kim@wittkowski-it.de>
--
-- This program is free software: you can redistribute it and/or modify
-- it under the terms of the GNU General Public License as published by
-- the Free Software Foundation, either version 3 of the License, or
-- (at your option) any later version.
--
-- This program is distributed in the hope that it will be useful,
-- but WITHOUT ANY WARRANTY; without even the implied warranty of
-- MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
-- GNU General Public License for more details.

CREATE TABLE IF NOT EXISTS llx_proposalvote (
	rowid           INTEGER AUTO_INCREMENT PRIMARY KEY,
	fk_propal       INTEGER NOT NULL,
	fk_user         INTEGER NOT NULL,
	vote_status     SMALLINT DEFAULT 0 NOT NULL,
	vote_comment    TEXT,
	vote_date       DATETIME NOT NULL,
	tms             TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
	
	UNIQUE KEY uk_proposalvote_propal_user (fk_propal, fk_user),
	KEY idx_proposalvote_propal (fk_propal),
	KEY idx_proposalvote_user (fk_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- vote_status values:
-- 0 = Rejected
-- 1 = Approved
