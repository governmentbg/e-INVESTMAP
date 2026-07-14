<?php

declare(strict_types=1);

namespace schema;

use vakata\database\schema\Entity;

/**
 * @property int $publication
 * @property string $created
 * @property ?string $updated
 * @property int $status
 * @property int $account
 * @property string $note
 * @property int $type
 * @property ?string $slug_bg
 * @property ?string $slug_en
 * @property string $name_bg
 * @property string $name_en
 * @property ?int $city
 * @property string $description_bg
 * @property string $description_en
 * @property ?string $address_bg
 * @property ?string $address_en
 * @property ?string $cadnum
 * @property ?string $latlon
 * @property ?string $polygon
 * @property ?int $area
 * @property ?int $free
 * @property ?string $category_bg
 * @property ?string $category_en
 * @property string $activities_bg
 * @property string $activities_en
 * @property ?int $year
 * @property ?int $completion
 * @property ?string $owner_bg
 * @property ?string $owner_en
 * @property ?int $ownership
 * @property ?string $site_bg
 * @property ?string $site_en
 * @property ?string $contacts_bg
 * @property ?string $contacts_en
 * @property ?string $investors_bg
 * @property ?string $investors_en
 * @property ?string $price_bg
 * @property ?string $rent_bg
 * @property ?string $rent_en
 * @property ?int $electricity
 * @property ?int $water
 * @property ?string $water_decription_bg
 * @property ?string $water_decription_en
 * @property ?int $sewage
 * @property ?string $sewage_description_bg
 * @property ?string $sewage_description_en
 * @property ?int $gas
 * @property ?int $internet
 * @property ?string $highways
 * @property ?string $stations
 * @property ?string $ports
 * @property ?string $airports
 * @property ?string $equipment
 * @property string $logistics_bg
 * @property string $logistics_en
 * @property string $regulations_bg
 * @property string $regulations_en
 * @property string $environment_bg
 * @property string $environment_en
 * @property string $parameters_bg
 * @property string $parameters_en
 * @property string $certificates_bg
 * @property string $certificates_en
 * @property ?int $renewable
 * @property ?string $renewable_description_bg
 * @property ?string $renewable_description_en
 * @property ?string $waste_bg
 * @property ?string $waste_en
 * @property ?string $services_bg
 * @property ?string $services_en
 * @property ?string $stores_bg
 * @property ?string $stores_en
 * @property ?string $taxes_bg
 * @property ?string $taxes_en
 * @property ?string $incentives_bg
 * @property ?string $incentives_en
 * @property ?int $img
 * @property ?string $documents
 * @property ?int $tech
 * @property ?string $ads
 * @property ?string $aos
 * @property ?string $notary
 * @property ?string $orders
 * @property ?string $descisions
 * @property ?string $contracts
 * @property ?string $protocols
 * @property ?string $others
 * @property ?string $representation
 * @property ?string $partner_eik
 * @property int $partner_main
 * @property ?int $greenfield
 * @property ?int $ownership_company
 * @property ?string $greenfield_description_bg
 * @property ?string $greenfield_description_en
 * @property ?int $expire_soon_notification
 * @property ?string $description_bg_html
 * @property ?string $description_en_html
 * @property ?string $price_en
 * @property \vakata\collection\Collection<int,NewsEntity> $news via publication_news
 * @property AccountsEntity $accounts
 * @property ?CentersEntity $centers
 * @property ?CitiesEntity $cities
 * @property ?NomencCompletionsEntity $nomenc_completions
 * @property ?NomencOwnershipsCompanyEntity $nomenc_ownerships_company
 * @property ?NomencOwnershipsEntity $nomenc_ownerships
 * @property NomencStatusesEntity $nomenc_statuses
 * @property NomencTypesEntity $nomenc_types
 * @property ?UploadsEntity $uploads
 * @property \vakata\collection\Collection<int,PublicationImagesEntity> $publication_images
 */
class PublicationsEntity extends Entity
{
    public bool $published = false;
}
