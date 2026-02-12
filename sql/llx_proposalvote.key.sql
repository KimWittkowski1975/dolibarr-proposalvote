-- Copyright (C) 2025 Kim Wittkowski <kim@wittkowski-it.de>
--
-- Foreign keys for llx_proposalvote table

ALTER TABLE llx_proposalvote ADD CONSTRAINT fk_proposalvote_fk_propal FOREIGN KEY (fk_propal) REFERENCES llx_propal (rowid);
ALTER TABLE llx_proposalvote ADD CONSTRAINT fk_proposalvote_fk_user FOREIGN KEY (fk_user) REFERENCES llx_user (rowid);
