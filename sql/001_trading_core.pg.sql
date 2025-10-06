CREATE EXTENSION IF NOT EXISTS pgcrypto;

CREATE TABLE IF NOT EXISTS accounts (
  id BIGSERIAL PRIMARY KEY,
  user_id BIGINT NOT NULL,
  currency TEXT NOT NULL DEFAULT 'USD',
  balance NUMERIC(18,8) NOT NULL DEFAULT 10000.00000000,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS idx_accounts_user ON accounts(user_id);

CREATE TABLE IF NOT EXISTS orders (
  id BIGSERIAL PRIMARY KEY,
  account_id BIGINT NOT NULL,
  symbol TEXT NOT NULL,
  side TEXT NOT NULL CHECK (side IN ('BUY','SELL')),
  type TEXT NOT NULL CHECK (type IN ('MARKET','LIMIT','STOP','STOP_LIMIT','TP','SL')),
  qty NUMERIC(18,8) NOT NULL,
  price NUMERIC(18,8),
  stop_price NUMERIC(18,8),
  status TEXT NOT NULL DEFAULT 'NEW' CHECK (status IN ('NEW','PARTIALLY_FILLED','FILLED','CANCELLED','REJECTED')),
  client_time TIMESTAMPTZ,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
  updated_at TIMESTAMPTZ
);
CREATE INDEX IF NOT EXISTS idx_orders_account ON orders(account_id);
CREATE INDEX IF NOT EXISTS idx_orders_symbol ON orders(symbol);
CREATE INDEX IF NOT EXISTS idx_orders_status ON orders(status);

CREATE TABLE IF NOT EXISTS fills (
  id BIGSERIAL PRIMARY KEY,
  order_id BIGINT NOT NULL,
  price NUMERIC(18,8) NOT NULL,
  qty   NUMERIC(18,8) NOT NULL,
  fee_bps NUMERIC(9,4) NOT NULL DEFAULT 0.0000,
  created_at TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE INDEX IF NOT EXISTS idx_fills_order ON fills(order_id);

CREATE TABLE IF NOT EXISTS positions (
  id BIGSERIAL PRIMARY KEY,
  account_id BIGINT NOT NULL,
  symbol TEXT NOT NULL,
  qty NUMERIC(18,8) NOT NULL DEFAULT 0,
  avg_price NUMERIC(18,8) NOT NULL DEFAULT 0,
  updated_at TIMESTAMPTZ NOT NULL DEFAULT now()
);
CREATE UNIQUE INDEX IF NOT EXISTS uniq_positions_account_symbol ON positions(account_id, symbol);

CREATE TABLE IF NOT EXISTS transactions (
  id BIGSERIAL PRIMARY KEY,
  account_id BIGINT NOT NULL,
  type TEXT NOT NULL CHECK (type IN ('DEPOSIT','WITHDRAW')),
  amount NUMERIC(18,8) NOT NULL,
  status TEXT NOT NULL DEFAULT 'PENDING' CHECK (status IN ('PENDING','APPROVED','REJECTED')),
  created_at TIMESTAMPTZ NOT NULL DEFAULT now(),
  approved_at TIMESTAMPTZ
);
CREATE INDEX IF NOT EXISTS idx_tx_account ON transactions(account_id);
CREATE INDEX IF NOT EXISTS idx_tx_status  ON transactions(status);

CREATE TABLE IF NOT EXISTS candles (
  id BIGSERIAL PRIMARY KEY,
  symbol TEXT NOT NULL,
  resolution TEXT NOT NULL,
  ts BIGINT NOT NULL,
  open  NUMERIC(18,8) NOT NULL,
  high  NUMERIC(18,8) NOT NULL,
  low   NUMERIC(18,8) NOT NULL,
  close NUMERIC(18,8) NOT NULL,
  volume NUMERIC(18,8) NOT NULL DEFAULT 0
);
CREATE UNIQUE INDEX IF NOT EXISTS uniq_candles_bar ON candles(symbol, resolution, ts);
