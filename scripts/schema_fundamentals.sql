-- 基本面/財務欄位（update_fundamentals.py 會寫入這些欄位）
-- 換機器或重建資料庫時執行一次即可。
ALTER TABLE stocks
  ADD COLUMN low_52w        DECIMAL(12,2) NULL,
  ADD COLUMN market_cap     BIGINT        NULL,
  ADD COLUMN eps            DECIMAL(10,2) NULL,
  ADD COLUMN forward_pe     DECIMAL(10,2) NULL,
  ADD COLUMN pb_ratio       DECIMAL(10,2) NULL,
  ADD COLUMN revenue        BIGINT        NULL,
  ADD COLUMN revenue_growth DECIMAL(16,4) NULL,
  ADD COLUMN profit_margin  DECIMAL(16,4) NULL,
  ADD COLUMN roe            DECIMAL(16,4) NULL,
  ADD COLUMN sector         VARCHAR(50)   NULL,
  ADD COLUMN industry       VARCHAR(80)   NULL,
  ADD COLUMN fund_updated   DATETIME      NULL;
