alter table publications
    drop column description_bg_html,
    drop column description_en_html;

alter table publications_pub
    drop column description_bg_html,
    drop column description_en_html;