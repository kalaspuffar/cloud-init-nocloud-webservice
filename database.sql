CREATE TABLE configs (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  uuid VARCHAR(20),
  name VARCHAR(200),
  meta_data TEXT,
  user_data TEXT,
  vendor_data TEXT,
  network_config TEXT,
  updated_at TEXT NOT NULL DEFAULT (strftime('%Y-%m-%dT%H:%M:%fZ', 'now'))
);
