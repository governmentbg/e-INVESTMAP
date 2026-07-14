ALTER TABLE publications RENAME COLUMN price_bg TO price;
ALTER TABLE publications DROP COLUMN price_en;
ALTER TABLE publications_pub RENAME COLUMN price_bg TO price;
ALTER TABLE publications_pub ALTER COLUMN price TYPE decimal USING price::decimal;
ALTER TABLE publications_pub DROP COLUMN price_en;