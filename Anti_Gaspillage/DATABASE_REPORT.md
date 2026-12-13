# Anti_Gaspillage Module Database Report (`waste_db`)

## 1. Database & Connection
- **Database**: `waste_db` (`utf8mb4` / `utf8mb4_unicode_ci`, InnoDB)
- **Config**: `Anti_Gaspillage/config.php`
- **Isolation**: Connects exclusively to `waste_db`. Zero cross-database foreign keys or dependencies.

## 2. Tables Kept, Modified, or Removed
| Table | Status | Details |
| :--- | :--- | :--- |
| `waste_offers` | Modified | Replaced `idx_wo_status` with composite `idx_wo_status_qty (status, quantity_available)` and added `idx_wo_pickup_date (pickup_date)`. |
| `waste_reservations` | Modified | Removed redundant `idx_wr_code` (already `UNIQUE` on `reservation_code`); added `idx_wr_created (created_at)`. |
| `challenges` | Modified | Added `idx_challenges_active (is_active)`. |
| `user_challenges` | Modified | Removed redundant `idx_uc_user` (covered by `uk_user_challenge`). |

## 3. Code & SQL Safety Improvements
- `Anti_Gaspillage/models/schema.sql`: Removed destructive `DROP TABLE IF EXISTS`; converted to `CREATE TABLE IF NOT EXISTS`.

## 4. Rollback Instructions
Restore the pre-migration database from `backups/db/waste_db_backup.sql`:
```bash
mysql -u root waste_db < backups/db/waste_db_backup.sql
```

## 5. Test Results
- PHP syntax check: Passed (0 errors).
- Database connection (`SELECT DATABASE()`): `waste_db` OK.
- `WasteModel` CRUD + `reserveOffer()` transaction + `utf8mb4` (FR/AR): Passed.
- FrontOffice rendering (`fr`, `en`, `ar`): Passed.
