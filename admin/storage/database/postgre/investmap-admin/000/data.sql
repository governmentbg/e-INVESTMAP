insert into regions (region, name_bg, name_en) values (1, 'Област', 'Region');
insert into municipalities (municipality, region, name_bg, name_en) values (1, 1, 'Община', 'Municipality');
insert into cities (city, municipality, name_bg, name_en) values (1, 1, 'Град', 'City');

insert into nomenc_statuses (name_bg, name_en) values ('Чернова', 'Draft');
insert into nomenc_statuses (name_bg, name_en) values ('Изчакваща одобрение', 'For review');
insert into nomenc_statuses (name_bg, name_en) values ('Публикувана', 'Published');
insert into nomenc_statuses (name_bg, name_en) values ('Архивирана', 'Archived');
insert into nomenc_statuses (name_bg, name_en) values ('Изчакваща архивиране', 'For archive');

insert into nomenc_types (name_bg, name_en) values ('Имот', 'Property');
insert into nomenc_types (name_bg, name_en) values ('Зона', 'Zone');
insert into nomenc_types (name_bg, name_en) values ('Технологичен парк', 'Tech park');
insert into nomenc_types (name_bg, name_en) values ('Партньор', 'Partner');

insert into nomenc_completions (name_bg, name_en) values ('завършена', 'completed');
insert into nomenc_completions (name_bg, name_en) values ('в процес на изграждане', 'under construction');

insert into nomenc_ownerships (name_bg, name_en) values ('частна', 'private');
insert into nomenc_ownerships (name_bg, name_en) values ('общинска', 'municipality');
insert into nomenc_ownerships (name_bg, name_en) values ('държавна', 'state');

insert into accounts (created, name, id, id_type) VALUES (NOW(), 'БАИ', 'БАИ', 'БАИ');
insert into accounts (created, name, id, id_type) VALUES (NOW(), 'МИР', 'МИР', 'МИР');

INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('publications', 'publications', 1, '\investmap\modules\publications\PublicationsModule', 3);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('accounts', 'accounts', 1, '\investmap\modules\accounts\AccountsModule', 2);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('requests', 'requests', 1, '\investmap\modules\requests\RequestsModule', 1);

INSERT INTO permissions (perm, created) VALUES ('accounts', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'accounts', NOW());
INSERT INTO permissions (perm, created) VALUES ('publications', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'publications', NOW());
INSERT INTO permissions (perm, created) VALUES ('publications/moderator', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'publications/moderator', NOW());
INSERT INTO permissions (perm, created) VALUES ('publications/tech', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'publications/tech', NOW());

update modules set pos = pos + 10 where classname LIKE '%\\site\\%';

