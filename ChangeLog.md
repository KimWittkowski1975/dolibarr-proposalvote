# ProposalVote Module - ChangeLog

All notable changes to this project will be documented in this file.

---

## [1.0.2] - 2026-02-12

### ✨ UI Improvements:
- **Bar Chart Visualization** - Replaced simple vote statistics list with visual horizontal bar chart
  - Shows percentage distribution of approved vs. rejected votes
  - Color-coded: Green for approved, red for rejected
  - Displays percentages directly on bar segments (if >= 15%)
  - Interactive tooltips showing exact values
  - Responsive design with smooth gradient backgrounds
- **Enhanced Statistics Display** - Legend shows icons, counts, and percentages for both vote types
- **Better User Experience** - Visual representation makes vote results immediately clear

---

## [1.0.1] - 2026-02-12

### 🐛 Bug Fixes:
- **Critical Fix:** Added missing `$this->const_name` property to module descriptor
  - Required for proper module activation (MAIN_MODULE_PROPOSALVOTE constant creation)
  - Without this, module appeared activated but toggle stayed gray
  - Now uses: `$this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);`
- **Fix:** Corrected module dependency from 'modPropal' to 'modPropale' (proper class name)
- **Fix:** Fixed undefined `$this->_sql` in init() method (now uses local `$sql` array)
- **Fix:** Removed syntax errors in admin/setup.php (arrow characters replaced with dashes)

---

## [1.0.0] - 2026-02-12

### 🎉 Initial Release

#### ✨ Features Added:
- **Vote Tab on Proposals** - New "VOTE" tab on proposal card
- **Voting Functionality** - Users can approve or reject proposals
- **Vote Management** - Create, update, and view votes
- **Vote Statistics** - Display total votes, approved, and rejected counts
- **Permission System** - Three-level permission structure:
  - `read` - View VOTE tab
  - `write` - Vote on proposals
  - `viewall` - See all votes (for managers)
- **Owner Visibility** - Proposal authors automatically see all votes
- **Privacy** - Regular users only see their own vote
- **Vote Comments** - Optional comment field for each vote
- **Vote History** - List of all votes with user names and timestamps
- **UI Integration** - Using Dolibarr UI System (badges, buttons, tables)
- **Multi-Language** - German (de_DE) and English (en_US) translations

#### 🗄️ Database:
- Created `llx_proposalvote` table
- Foreign keys to `llx_propal` and `llx_user`
- Unique constraint: One vote per user per proposal

#### 📁 Files Created:
- `core/modules/modProposalVote.class.php` - Module descriptor
- `class/proposalvote.class.php` - Vote CRUD class
- `proposalvote_tab.php` - Vote tab page
- `admin/setup.php` - Module setup page
- `sql/llx_proposalvote.sql` - Database table
- `sql/llx_proposalvote.key.sql` - Foreign keys
- `langs/de_DE/proposalvote.lang` - German translations
- `langs/en_US/proposalvote.lang` - English translations
- `README.md` - Documentation
- `ChangeLog.md` - This file

#### 🎨 UI Components:
- Vote statistics box with badges
- Vote form with radio buttons (approve/reject)
- Comment textarea
- All votes table (for owners/managers)
- Status badges (green=approved, red=rejected)
- Icons (tick/cross)

#### 🔐 Security:
- Permission checks on all pages
- Module enabled check
- Owner validation
- SQL injection prevention
- XSS protection on comments

#### 📝 Business Logic:
- Check if user already voted
- Detect proposal author automatically
- Vote creation vs. update logic
- Vote statistics calculation
- User name display in vote list

---

## Future Versions (Planned)

### [1.1.0] - TBD
- **Email Notifications** - Notify proposal author on new vote
- **Vote Deadline** - Optional voting period
- **Vote Locking** - Lock votes after proposal validation

### [1.2.0] - TBD
- **Dashboard Widget** - Show pending votes
- **Vote Reports** - Statistics and analytics
- **Vote Reminders** - Remind users to vote

---

**Module Number:** 8100000  
**Dolibarr Version:** 21.0+  
**Author:** Kim Wittkowski <kim@wittkowski-it.de>

---

## Version Format

Format: `[MAJOR.MINOR.PATCH]`

- **MAJOR** - Incompatible API changes or major features
- **MINOR** - New features, backwards compatible
- **PATCH** - Bug fixes, backwards compatible

---

**Last Updated:** 2026-02-12
