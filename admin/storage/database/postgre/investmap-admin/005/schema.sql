alter table publications
    add column description_bg_html text,
    add column description_en_html text;

alter table publications_pub
    add column description_bg_html text,
    add column description_en_html text;