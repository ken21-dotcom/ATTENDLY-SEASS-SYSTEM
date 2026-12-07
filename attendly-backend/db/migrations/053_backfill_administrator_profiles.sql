-- Migration 053: ensure every administrator user has an administrators row.
--
-- approved_by / decided_by / enrolled_by reference administrators(user_id).
-- An admin account created without its profile row makes every approval fail
-- with a foreign-key error. This backfill is additive and idempotent: it only
-- inserts the missing rows and never changes or removes existing data.

INSERT IGNORE INTO administrators (user_id)
SELECT u.id
FROM users u
WHERE u.role = 'administrator';
