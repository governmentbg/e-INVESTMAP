INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('banners', 'banners', 1, '\investmap\modules\banners\BannersModule', 1003);

-- nomenc
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('completions', 'completions', 1, '\investmap\modules\completions\CompletionsModule', 1004);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('types', 'types', 1, '\investmap\modules\types\TypesModule', 1005);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('ownerships', 'ownerships', 1, '\investmap\modules\ownerships\OwnershipsModule', 1006);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('statuses', 'statuses', 1, '\investmap\modules\statuses\StatusesModule', 1007);

-- ekkate
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('regions', 'regions', 1, '\investmap\modules\regions\RegionsModule', 1008);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('municipalities', 'municipalities', 1, '\investmap\modules\municipalities\MunicipalitiesModule', 1009);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('cities', 'cities', 1, '\investmap\modules\cities\CitiesModule', 1010);
INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('centers', 'centers', 1, '\investmap\modules\centers\CentersModule', 1011);

INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('nsi', 'nsi', 1, '\investmap\modules\nsi\NsiModule', 4);

INSERT INTO permissions (perm, created) VALUES ('banners', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'banners', NOW());
INSERT INTO permissions (perm, created) VALUES ('completions', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'completions', NOW());
INSERT INTO permissions (perm, created) VALUES ('types', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'types', NOW());
INSERT INTO permissions (perm, created) VALUES ('ownerships', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'ownerships', NOW());
INSERT INTO permissions (perm, created) VALUES ('statuses', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'statuses', NOW());
INSERT INTO permissions (perm, created) VALUES ('regions', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'regions', NOW());
INSERT INTO permissions (perm, created) VALUES ('municipalities', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'municipalities', NOW());
INSERT INTO permissions (perm, created) VALUES ('cities', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'cities', NOW());
INSERT INTO permissions (perm, created) VALUES ('centers', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'centers', NOW());
INSERT INTO permissions (perm, created) VALUES ('nsi', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'nsi', NOW());

