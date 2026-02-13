# ProposalVote Module for Dolibarr

**Version:** 1.0.2  
**Author:** Kim Wittkowski <kim@wittkowski-it.de>  
**License:** GPL v3+  
**Dolibarr Version:** 21.0+  

---

## 📋 Overview

ProposalVote adds voting functionality to Dolibarr proposals. Users with appropriate permissions can approve or reject proposals via a new "VOTE" tab on the proposal card.

### Key Features:
- ✅ **Vote on Proposals** - Users can approve or reject proposals
- ✅ **Vote History** - Proposal authors can see all votes
- ✅ **Privacy** - Regular users only see their own vote
- ✅ **Vote Statistics** - Overview of total votes, approvals, and rejections
- ✅ **Vote Comments** - Optional comments for each vote
- ✅ **Vote Updates** - Users can change their vote
- ✅ **Permission-Based** - Fine-grained access control

---

## 🚀 Installation

### 1. Copy Module Files
```bash
cp -r proposalvote /usr/share/dolibarr/htdocs/custom/
chown -R www-data:www-data /usr/share/dolibarr/htdocs/custom/proposalvote
```

### 2. Enable Module
1. Go to **Setup → Modules**
2. Find **ProposalVote** in the list
3. Click **Activate**

### 3. Assign Permissions
1. Go to **Home → Users → [Username]**
2. Tab: **Rights**
3. Find **ProposalVote** section
4. Check permissions as needed:
   - **Read proposal votes** - View the VOTE tab
   - **Vote on proposals** - Can vote (approve/reject)
   - **View all votes on proposals** - See all votes (normally for proposal authors)
5. Click **Save**

---

## 🎯 Usage

### For Voters:
1. Open a proposal: **Commercial → Proposals → [Select Proposal]**
2. Click the **VOTE** tab
3. Select **Approve** or **Reject**
4. Optionally add a comment
5. Click **Save Vote**
6. You can change your vote anytime

### For Proposal Authors:
1. Open your proposal
2. Click the **VOTE** tab
3. See **Vote Statistics** (total, approved, rejected)
4. See **All Votes** list with:
   - User name
   - Vote status
   - Comment
   - Vote date

---

## 🔐 Permissions

| Permission | Description | Typical Users |
|-----------|-------------|---------------|
| **Read** | View VOTE tab | All users who should see voting |
| **Write** | Vote on proposals | Users who vote on proposals |
| **View All** | See all votes | Proposal authors, managers |

**Note:** Proposal authors (user_author_id) automatically see all votes for their proposals, even without the "View All" permission.

---

## 🗄️ Database

### Table: `llx_proposalvote`

| Field | Type | Description |
|-------|------|-------------|
| rowid | INT | Primary key |
| fk_propal | INT | Proposal ID (FK to llx_propal) |
| fk_user | INT | User ID (FK to llx_user) |
| vote_status | SMALLINT | 0=Rejected, 1=Approved |
| vote_comment | TEXT | Optional comment |
| vote_date | DATETIME | Vote timestamp |
| tms | TIMESTAMP | Last modification |

**Constraints:**
- Unique: One vote per user per proposal
- Foreign Keys: fk_propal → llx_propal(rowid), fk_user → llx_user(rowid)

---

## 🎨 UI Components

Uses official Dolibarr UI System:
- **Badges** - `dolGetBadge()` for status display (green=approved, red=rejected)
- **Icons** - `img_picto()` for tick/cross
- **Tables** - Standard `.noborder .centpercent` classes
- **Buttons** - `.button` class for submit buttons
- **Forms** - Standard Dolibarr form structure

---

## 📝 Technical Details

### Files Structure:
```
proposalvote/
├── admin/
│   └── setup.php                           # Module configuration page
├── class/
│   └── proposalvote.class.php              # Vote CRUD operations
├── core/
│   ├── modules/
│   │   └── modProposalVote.class.php       # Module descriptor
│   └── triggers/                           # (future: email notifications)
├── langs/
│   ├── de_DE/
│   │   └── proposalvote.lang               # German translations
│   └── en_US/
│       └── proposalvote.lang               # English translations
├── sql/
│   ├── llx_proposalvote.sql                # Table creation
│   └── llx_proposalvote.key.sql            # Foreign keys
├── proposalvote_tab.php                     # Vote tab page
├── README.md                                # This file
└── ChangeLog.md                             # Version history
```

### Key Classes:

#### ProposalVote Class (`class/proposalvote.class.php`)
- `create()` - Create new vote
- `fetch()` - Load vote by ID or by proposal+user
- `update()` - Update existing vote
- `delete()` - Delete vote
- `fetchAllByProposal()` - Get all votes for a proposal
- `hasUserVoted()` - Check if user has voted
- `getVoteStatistics()` - Get vote statistics (total, approved, rejected)

---

## 🔄 Workflow

### User Voting Process:
1. User opens proposal → VOTE tab
2. System checks:
   - ✅ Module enabled
   - ✅ User has `read` permission
   - ✅ User has `write` permission (for voting)
3. If user already voted → show existing vote
4. User selects approve/reject + optional comment
5. Click "Save Vote" → creates or updates vote
6. Success message displayed

### Owner/Manager View:
1. Proposal author opens proposal → VOTE tab
2. System checks:
   - ✅ User is author (`user_author_id`) OR
   - ✅ User has `viewall` permission
3. Show:
   - Vote statistics (total, approved, rejected)
   - List of all votes with user names, status, comments, dates

---

## 🚧 Future Enhancements (Optional)

Potential features for future versions:
- 📧 **Email Notifications** - Notify proposal author when vote is cast
- 📊 **Dashboard Widget** - Show pending votes
- ⏰ **Vote Deadlines** - Optional voting period
- 🔒 **Vote Locking** - Lock votes after proposal validation
- 📈 **Vote Reports** - Statistics and analytics
- 🔔 **Reminders** - Remind users to vote

---

## 🐛 Troubleshooting

### "Access Forbidden" Error
**Cause:** Missing permissions  
**Solution:** Go to Setup → Users → Rights → ProposalVote → Check "Read" and "Write"

### VOTE Tab Not Visible
**Cause:** Module not enabled or missing `read` permission  
**Solution:** 
1. Check Setup → Modules → ProposalVote is activated
2. Check user has `read` permission
3. Clear cache: `find /tmp -name "*proposalvote*" -delete`
4. Logout and login again

### Cannot See Other Votes
**Cause:** Not proposal author and no `viewall` permission  
**Solution:** This is by design. Only proposal authors see all votes unless user has `viewall` permission.

### Vote Not Saving
**Check:**
1. User has `write` permission
2. Check Apache error logs: `tail -30 /var/log/apache2/error.log | grep proposalvote`
3. Check database table exists: `SHOW TABLES LIKE 'llx_proposalvote';`

---

## 📞 Support

- **Developer:** Kim Wittkowski IT
- **Email:** kim@wittkowski-it.de
- **Website:** https://wittkowski-it.de
- **Git Repository:** (internal)

---

## 📄 License

This program is free software: you can redistribute it and/or modify it under the terms of the GNU General Public License as published by the Free Software Foundation, either version 3 of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful, but WITHOUT ANY WARRANTY; without even the implied warranty of MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the GNU General Public License for more details.

---

**© 2025 Kim Wittkowski IT**
