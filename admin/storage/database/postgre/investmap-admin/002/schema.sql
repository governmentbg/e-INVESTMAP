alter table publications
    add partner_eik varchar(20) default null;

alter table publications
    add partner_main integer default 0 not null;