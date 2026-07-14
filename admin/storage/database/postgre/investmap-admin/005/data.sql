UPDATE publications 
    SET description_bg_html = description_bg, description_en_html = description_en;
UPDATE publications_pub 
    SET description_bg_html = description_bg, description_en_html = description_en;

-- ALTER TABLE publications ALTER COLUMN description_bg_html SET NOT NULL;
-- ALTER TABLE publications ALTER COLUMN description_en_html SET NOT NULL;

-- ALTER TABLE publications_pub ALTER COLUMN description_bg_html SET NOT NULL;
-- ALTER TABLE publications_pub ALTER COLUMN description_en_html SET NOT NULL;
