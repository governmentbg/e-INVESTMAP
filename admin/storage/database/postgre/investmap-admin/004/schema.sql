alter table nomenc_types
    add pos int2 default 0;


 create table nomenc_ownerships_company
(
    ownership serial
        constraint nomenc_ownerships_company_pk
            primary key,
    name_en varchar(50),
    name_bg varchar(50)
);

alter table publications
    add column  ownership_company  int2
        constraint publications_nomenc_ownership_company_ownership_fk
            references nomenc_ownerships_company;

alter table publications_pub
    add column ownership_company  int2
        constraint publications_pub_nomenc_ownership_company_ownership_fk
            references nomenc_ownerships_company;


alter table publications
    add column greenfield_description_bg varchar(500),
    add column greenfield_description_en varchar(500);

alter table publications_pub
    add column greenfield_description_bg varchar(500),
    add column greenfield_description_en varchar(500);

alter table nsi
    add column updated date;


alter table publications_pub
    add column  account int
        constraint publications_pub_accounts_fk
            references accounts;

alter table publications
    add column expire_soon_notification int default 0;

alter table publications_pub
    add column expire_soon_notification int default 0;