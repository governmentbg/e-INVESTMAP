create table regions
(
    region integer     not null
        constraint regions_pk
            primary key,
    name_bg   varchar(50) not null,
    name_en   varchar(50) not null
);

create table municipalities
(
    municipality integer not null
        constraint municipalities_pk
            primary key,
    region       integer not null
        constraint municipalities_regions_region_fk
            references regions,
    name_bg         varchar(100) not null,
    name_en         varchar(100) not null
);

create table cities
(
    city         integer not null
        constraint cities_pk
            primary key,
    municipality integer not null
        constraint cities_municipalities_municipality_fk
            references municipalities,
    name_bg         varchar(150) not null,
    name_en         varchar(150) not null
);

create table nsi
(
    nsi  serial
        constraint nsi_pk
            primary key,
    region       integer not null
        constraint municipalities_regions_region_fk
            references regions,
    k varchar(50),
    v varchar(500)
);

create table centers
(
    tech serial
        constraint centers_pk
            primary key,
    name_en varchar(2000),
    name_bg varchar(2000)
);

create table nomenc_types
(
    type serial
        constraint nomenc_types_pk
            primary key,
    name_en varchar(50),
    name_bg varchar(50)
);

create table nomenc_statuses
(
    status serial
        constraint nomenc_statuses_pk
            primary key,
    name_en varchar(50),
    name_bg varchar(50)
);

create table nomenc_ownerships
(
    ownership serial
        constraint nomenc_ownerships_pk
            primary key,
    name_en varchar(50),
    name_bg varchar(50)
);

create table nomenc_completions
(
    completion serial
        constraint nomenc_completions_pk
            primary key,
    name_en varchar(50),
    name_bg varchar(50)
);

create table accounts
(
    account           serial
        constraint accounts_pk
            primary key,
    created               timestamp    not null,
    name                     varchar(200) not null,
    id                  varchar(15) not null,
    id_type                  varchar(10) not null
);

create table account_egns
(
    account integer not null
        constraint account_egns_account_fk
            references accounts,
    egn                  varchar(10) not null,
    constraint account_egns_pk
        primary key (account, egn)
);

create table requests
(
    request           serial
        constraint requests_pk
            primary key,
    created               timestamp    not null,
    id                  varchar(15) not null,
    id_type                  varchar(10) not null,
    name                     varchar(200) not null,
    note                     varchar(500) not null,
    usr integer not null
        constraint requests_usr_fk
            references users,
    egn                  varchar(10) not null,
    documents            jsonb,
    approved            int2 not null
);

create table publications
(
    publication           serial
        constraint publications_pk
            primary key,
    created               timestamp    not null,
    updated               timestamp    not null,
    status                int2         not null
        constraint publications_nomenc_statuses_fk
            references nomenc_statuses,
    account                int         not null
        constraint publications_accounts_fk
            references accounts,
    note                  varchar(500) not null DEFAULT '',
    type                  int2         not null
        constraint publications_nomenc_types_fk
            references nomenc_types,
    slug_bg                  varchar(500),
    slug_en                  varchar(500),
    name_bg                  varchar(500) not null,
    name_en                  varchar(500) not null,
    city                  integer
        constraint publications_cities_city_fk
            references cities,
    description_bg           text not null,
    description_en           text not null,
    address_bg               varchar(500),
    address_en               varchar(500),
    cadnum                jsonb,
    latlon                jsonb,
    polygon               jsonb,
    area                  integer,
    free                  integer,
    category_bg              varchar(500),
    category_en              varchar(500),
    activities_bg            text not null,
    activities_en            text not null,
    year                  integer,
    completion            int2
        constraint publications_nomenc_completions_completion_fk
            references nomenc_completions,
    owner_bg                 varchar(200),
    owner_en                 varchar(200),
    ownership             int2
        constraint publications_nomenc_ownerships_ownership_fk
            references nomenc_ownerships,
    site_bg               varchar(200),
    site_en               varchar(200),
    contacts_bg              jsonb,
    contacts_en              jsonb,
    investors_bg             varchar(5000),
    investors_en             varchar(5000),
    price                 varchar(500),
    rent_bg                  varchar(500),
    rent_en                  varchar(500),
    electricity           integer,
    water                 int2,
    water_decription_bg      varchar(500),
    water_decription_en      varchar(500),
    sewage                int2,
    sewage_description_bg    varchar(500),
    sewage_description_en    varchar(500),
    gas                   int2,
    internet              int2,
    highways              jsonb,
    stations              jsonb,
    ports                 jsonb,
    airports              jsonb,
    equipment             jsonb,
    logistics_bg             text not null,
    logistics_en             text not null,
    regulations_bg           text not null,
    regulations_en           text not null,
    environment_bg           text not null,
    environment_en           text not null,
    parameters_bg            text not null,
    parameters_en            text not null,
    certificates_bg          text not null,
    certificates_en          text not null,
    renewable             int2,
    renewable_description_bg varchar(500),
    renewable_description_en varchar(500),
    waste_bg                 varchar(500),
    waste_en                 varchar(500),
    services_bg              varchar(500),
    services_en              varchar(500),
    stores_bg                varchar(500),
    stores_en                varchar(500),
    taxes_bg                 varchar(500),
    taxes_en                 varchar(500),
    incentives_bg            varchar(500),
    incentives_en            varchar(500),
    img                   integer
        constraint publications_uploads_id_fk
            references uploads,
    documents             jsonb,
    tech                   integer
        constraint publications_centers_id_fk
            references centers,
    ads                   jsonb,
    aos                   jsonb,
    notary                jsonb,
    orders                jsonb,
    descisions            jsonb,
    contracts             jsonb,
    protocols             jsonb,
    others                jsonb,
    representation        jsonb
);

create table publications_pub
(
    publication           serial
        constraint publications_pub_pk
            primary key,
    created               timestamp    not null,
    updated               timestamp    not null,
    status                int2         not null
        constraint publications_pub_nomenc_statuses_fk
            references nomenc_statuses,
    type                  int2         not null
        constraint publications_pub_nomenc_types_fk
            references nomenc_types,
    slug_bg                  varchar(500),
    slug_en                  varchar(500),
    name_bg                  varchar(500) not null,
    name_en                  varchar(500) not null,
    city                  integer
        constraint publications_pub_cities_city_fk
            references cities,
    description_bg           text not null,
    description_en           text not null,
    address_bg               varchar(500),
    address_en               varchar(500),
    cadnum                jsonb,
    latlon                jsonb,
    polygon               jsonb,
    area                  integer,
    free                  integer,
    category_bg              varchar(500),
    category_en              varchar(500),
    activities_bg            text not null,
    activities_en            text not null,
    year                  integer,
    completion            int2
        constraint publications_pub_nomenc_completions_completion_fk
            references nomenc_completions,
    owner_bg                 varchar(200),
    owner_en                 varchar(200),
    ownership             int2
        constraint publications_pub_nomenc_ownerships_ownership_fk
            references nomenc_ownerships,
    site_bg               varchar(200),
    site_en               varchar(200),
    contacts_bg              jsonb,
    contacts_en              jsonb,
    investors_bg             varchar(500),
    investors_en             varchar(500),
    price                 decimal,
    rent_bg                  varchar(500),
    rent_en                  varchar(500),
    electricity           integer,
    water                 int2,
    water_decription_bg      varchar(500),
    water_decription_en      varchar(500),
    sewage                int2,
    sewage_description_bg    varchar(500),
    sewage_description_en    varchar(500),
    gas                   int2,
    internet              int2,
    highways              jsonb,
    stations              jsonb,
    ports                 jsonb,
    airports              jsonb,
    equipment             jsonb,
    logistics_bg             text not null,
    logistics_en             text not null,
    regulations_bg           text not null,
    regulations_en           text not null,
    environment_bg           text not null,
    environment_en           text not null,
    parameters_bg            text not null,
    parameters_en            text not null,
    certificates_bg          text not null,
    certificates_en          text not null,
    renewable             int2,
    renewable_description_bg varchar(500),
    renewable_description_en varchar(500),
    waste_bg                 varchar(500),
    waste_en                 varchar(500),
    services_bg              varchar(500),
    services_en              varchar(500),
    stores_bg                varchar(500),
    stores_en                varchar(500),
    taxes_bg                 varchar(500),
    taxes_en                 varchar(500),
    incentives_bg            varchar(500),
    incentives_en            varchar(500),
    img                   integer
        constraint publications_pub_uploads_id_fk
            references uploads,
    documents             jsonb,
    tech                   integer
        constraint publications_pub_centers_id_fk
            references centers
);

create table publication_images
(
    publication integer not null constraint publication_images_publications_publication_fk
            references publications,
    img         integer not null
        constraint publication_images_uploads_id_fk
            references uploads,
    pos         integer,
    constraint publication_images_pk
        primary key (publication, img)
);

create table publication_pub_images
(
    publication integer not null
        constraint publication_pub_images_publications_pub_publication_fk
            references publications_pub,
    img         integer not null
        constraint publication_pub_images_uploads_id_fk
            references uploads,
    pos         integer,
    constraint publication_pub_images_pk
        primary key (publication, img)
);

create table publication_news
(
    publication integer not null
        constraint publication_news_publications_publication_fk
            references publications,
    news        integer not null
        constraint publication_news_news_news_fk
            references news,
    constraint publication_news_pk
        primary key (publication, news)
);

create table publication_pub_news
(
    publication integer not null
        constraint publication_news_publications_pub_publication_fk
            references publications_pub,
    news        integer not null
        constraint publication_pub_news_news_news_fk
            references news,
    constraint publication_pub_news_pk
        primary key (publication, news)
);
