create table banners
(
    banner           serial
        constraint banners_pk
            primary key,
    img  integer  NOT NULL
        constraint banners_uploads_id_fk
            references uploads,
    pos integer DEFAULT 0,
    link varchar(500),              
    title_bg   varchar(50) not null,
    title_en   varchar(50) not null
);


create table news_images
(
    news integer not null
        constraint news_images_news_news_fk
            references news,
    img         integer not null
        constraint news_images_uploads_id_fk
            references uploads,
    pos         integer,
    constraint news_images_pk
        primary key (news, img)
);