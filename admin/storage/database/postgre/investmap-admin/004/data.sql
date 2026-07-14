update publications set type = 2 where type = 3;
update publications_pub set type = 2 where type = 3;

delete from nomenc_types where type = 3;

update nomenc_types 
    set name_en = 'Industrial zones/parks', name_bg = 'Иднустриални зони/паркове', 
        pos = 1
    where type = 2;

update nomenc_types set pos = 2 where type = 4;
update nomenc_types set pos = 3 where type = 1;


insert into nomenc_ownerships_company (name_bg, name_en) values ('Частна собственост', 'Private property');
insert into nomenc_ownerships_company (name_bg, name_en) values ('Частна общинска собственост', 'Private municipal property');
insert into nomenc_ownerships_company (name_bg, name_en) values ('Частна държавна собственост', 'Private state property');
insert into nomenc_ownerships_company (name_bg, name_en) values ('Смесен общински и държавен имот', 'Mixed municipal and state property');



INSERT INTO modules (name, slug, loaded, classname, pos) VALUES ('ownerships_company', 'ownerships_company', 1, '\investmap\modules\ownershipsCompany\OwnershipCompanysModule', 1007);

INSERT INTO permissions (perm, created) VALUES ('ownerships_company', NOW());
INSERT INTO group_permissions (grp, perm, created) VALUES (1, 'ownerships_company', NOW());

update modules set pos = 1008 where slug = 'statuses';


-- Смесен общински и държавен имот става Частна държавна собственост
update publications set ownership = 3 where ownership = 4;
update publications_pub set ownership = 3 where ownership = 4;

-- индустриална зона и парк стават частна собственост
update publications set ownership = 1 where ownership in(5,6);
update publications_pub set ownership = 1 where ownership in (5,6);

delete from nomenc_ownerships where ownership in (4,5,6);


UPDATE
  publications_pub
SET
  account= publications.account
FROM
  publications
WHERE
  publications_pub.publication = publications.publication;


ALTER TABLE publications_pub ALTER COLUMN account SET NOT NULL;
  

-- 2024
update nsi set updated = '2024-12-31' where k in (
  'labor_force', 'economic_activity_coefficient', 
  'employed_persons', 'occupancy_rate',
  'unemployed_persons', 'unemployment_rate', 
  'population_district', 
  'higher_education', 'enrolled_students', 'graduate_students'
);

-- 2023
update nsi set updated = '2023-12-31' where k in (
  'average_annual_salary'
);

