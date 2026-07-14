ALTER TABLE publications RENAME COLUMN price TO price_bg;
ALTER TABLE publications ALTER COLUMN price_bg TYPE varchar(500) USING price_bg::varchar(500);
ALTER TABLE publications ADD price_en varchar(500) NULL;
ALTER TABLE publications_pub RENAME COLUMN price TO price_bg;
ALTER TABLE publications_pub ALTER COLUMN price_bg TYPE varchar(500) USING price_bg::varchar(500);
ALTER TABLE publications_pub ADD price_en varchar(500) NULL;
