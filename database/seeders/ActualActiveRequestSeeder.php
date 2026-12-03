<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ActualActiveRequestSeeder extends Seeder
{
    /**
     * Run the migrated active Assignment (LT) and Borrowing (ST) request seeds from AMS.
     * Total requests: 613 (742 active assets)
     */
    public function run(): void
    {
        $records = [
            [
                'request_number' => '2018-07-0002',
                'user_npk' => '083943',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1074, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0003',
                'user_npk' => '094081',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 998, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0004',
                'user_npk' => '104136',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 102, 'reasoning' => null, 'assets' => [['asset_id' => 1111, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0007',
                'user_npk' => '124274',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1024, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0010',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1059, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0011',
                'user_npk' => '124303',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1002, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0014',
                'user_npk' => '130090',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1016, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0016',
                'user_npk' => '134390',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 100, 'reasoning' => null, 'assets' => [['asset_id' => 1140, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0027',
                'user_npk' => '154565',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-06 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2092, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0029',
                'user_npk' => '043585',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1501, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0030',
                'user_npk' => '063688',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1506, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0001',
                'user_npk' => '023215',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2083, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0002',
                'user_npk' => '033031',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 99, 'reasoning' => null, 'assets' => [['asset_id' => 1125, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0005',
                'user_npk' => '083943',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1004, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0008',
                'user_npk' => '114219',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1032, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0009',
                'user_npk' => '124330',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 92, 'reasoning' => null, 'assets' => [['asset_id' => 1089, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0011',
                'user_npk' => '134413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2080, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2019-02-0013',
                'user_npk' => '134460',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1274, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2019-02-0014',
                'user_npk' => '144495',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1062, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0016',
                'user_npk' => '154574',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2082, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0022',
                'user_npk' => '184708',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1015, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0024',
                'user_npk' => '300317',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 993, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0028',
                'user_npk' => '307018',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 99, 'reasoning' => null, 'assets' => [['asset_id' => 1127, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0031',
                'user_npk' => '308618',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1164, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0032',
                'user_npk' => '309018',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1282, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2019-02-0043',
                'user_npk' => '022001',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'PC digunakan Shofia',
                'start_date' => '2019-02-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => 'PC digunakan Shofia', 'assets' => [['asset_id' => 981, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0044',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1280, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0001',
                'user_npk' => '020036',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1048, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0002',
                'user_npk' => '022020',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1498, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0004',
                'user_npk' => '023091',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2101, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0005',
                'user_npk' => '032029',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1571, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0006',
                'user_npk' => '033151',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1513, 'condition' => 'rusak', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0009',
                'user_npk' => '053507',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2070, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0010',
                'user_npk' => '063675',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1508, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0011',
                'user_npk' => '063680',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2095, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0012',
                'user_npk' => '063706',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1569, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2020-05-0014',
                'user_npk' => '073833',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1522, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0015',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1548, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1550, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0017',
                'user_npk' => '094062',
                'admin_npk' => '053573',
                'req_type' => 'st',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1499, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0019',
                'user_npk' => '104133',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2064, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0024',
                'user_npk' => '110007',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1052, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0025',
                'user_npk' => '110014',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1564, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0027',
                'user_npk' => '114175',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2098, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0028',
                'user_npk' => '114190',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1539, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0029',
                'user_npk' => '114195',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1503, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0031',
                'user_npk' => '114229',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1505, 'condition' => 'rusak', 'location_id' => 77]]],
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1566, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0037',
                'user_npk' => '124272',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1530, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0038',
                'user_npk' => '124278',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 987, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0039',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1031, 'condition' => 'rusak', 'location_id' => 77]]],
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1562, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0040',
                'user_npk' => '124316',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1030, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0042',
                'user_npk' => '130096',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1526, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0049',
                'user_npk' => '184679',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2107, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2020-05-0051',
                'user_npk' => '303617',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1525, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-06-0001',
                'user_npk' => '022020',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-06-16 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4987, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2020-09-0001',
                'user_npk' => '205009',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Workstation dibawa ke rumah',
                'start_date' => '2020-09-02 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => 'Workstation dibawa ke rumah', 'assets' => [['asset_id' => 2091, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-09-0002',
                'user_npk' => '020036',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-21 00:00:00',
                'items' => [
                    ['type_id' => 55, 'model_id' => 352, 'reasoning' => null, 'assets' => [['asset_id' => 5902, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0003',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-21 00:00:00',
                'items' => [
                    ['type_id' => 94, 'model_id' => 177, 'reasoning' => null, 'assets' => [['asset_id' => 2110, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 94, 'model_id' => 178, 'reasoning' => null, 'assets' => [['asset_id' => 2111, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 86, 'model_id' => 233, 'reasoning' => null, 'assets' => [['asset_id' => 2641, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0004',
                'user_npk' => '104153',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'asset RECON; Asset RECON',
                'start_date' => '2020-09-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => 'asset RECON', 'assets' => [['asset_id' => 1700, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => 'Asset RECON', 'assets' => [['asset_id' => 1701, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => null, 'assets' => [['asset_id' => 1702, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0006',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1690, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 52, 'model_id' => 169, 'reasoning' => null, 'assets' => [['asset_id' => 2058, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 55, 'model_id' => 352, 'reasoning' => null, 'assets' => [['asset_id' => 5928, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5929, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5930, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5931, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5932, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5933, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5934, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5935, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5936, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5937, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5944, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5945, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5946, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5947, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5948, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5949, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5950, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 5951, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 57, 'model_id' => 449, 'reasoning' => null, 'assets' => [['asset_id' => 6255, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 57, 'model_id' => 456, 'reasoning' => null, 'assets' => [['asset_id' => 6256, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6257, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6258, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6259, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6260, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 64, 'model_id' => 475, 'reasoning' => null, 'assets' => [['asset_id' => 6296, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 67, 'model_id' => 500, 'reasoning' => null, 'assets' => [['asset_id' => 6331, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0008',
                'user_npk' => '114190',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1681, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2020-09-0011',
                'user_npk' => '194795',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1679, 'condition' => 'rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0016',
                'user_npk' => '020036',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-25 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4164, 'condition' => 'bagus', 'location_id' => 197]]],
                ],
            ],
            [
                'request_number' => '2020-10-0001',
                'user_npk' => '033031',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3387, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0002',
                'user_npk' => '073749',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3388, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0003',
                'user_npk' => '073752',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3385, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2020-10-0004',
                'user_npk' => '083914',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3390, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2020-10-0005',
                'user_npk' => '083933',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 3118, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2020-10-0006',
                'user_npk' => '094062',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 3117, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2020-10-0007',
                'user_npk' => '124293',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3389, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0013',
                'user_npk' => '023215',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4589, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0014',
                'user_npk' => '023224',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3967, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0017',
                'user_npk' => '073833',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4576, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0018',
                'user_npk' => '073865',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4579, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0019',
                'user_npk' => '083913',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4577, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0020',
                'user_npk' => '083914',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 292, 'reasoning' => null, 'assets' => [['asset_id' => 4591, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0021',
                'user_npk' => '083943',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4575, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0022',
                'user_npk' => '094062',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3965, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0023',
                'user_npk' => '094081',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4585, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0024',
                'user_npk' => '104136',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4543, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0030',
                'user_npk' => '124274',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4582, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0031',
                'user_npk' => '124281',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3992, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2020-10-0032',
                'user_npk' => '124310',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4581, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0039',
                'user_npk' => '194723',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4550, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0043',
                'user_npk' => '194867',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3884, 'condition' => 'bagus', 'location_id' => 222]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4556, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0044',
                'user_npk' => '225148',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2717, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2020-10-0045',
                'user_npk' => '245423',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2683, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2020-10-0048',
                'user_npk' => '302616',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4695, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0052',
                'user_npk' => '308618',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 292, 'reasoning' => null, 'assets' => [['asset_id' => 4590, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0057',
                'user_npk' => '134362',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2093, 'condition' => 'bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-10-0058',
                'user_npk' => '134391',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 100, 'reasoning' => null, 'assets' => [['asset_id' => 1152, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-10-0061',
                'user_npk' => '194711',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 991, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-11-0001',
                'user_npk' => '104103',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2020-11-09 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 2067, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-11-0004',
                'user_npk' => '194820',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2020-11-09 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 1370, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-11-0009',
                'user_npk' => '104136',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1277, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-11-0011',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1546, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2021-02-0002',
                'user_npk' => '043585',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1717, 'condition' => 'bagus', 'location_id' => 228]]],
                ],
            ],
            [
                'request_number' => '2021-02-0003',
                'user_npk' => '134370',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'untuk user di site',
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'untuk user di site', 'assets' => [['asset_id' => 1708, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1709, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1710, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2021-02-0004',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'user di site',
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'user di site', 'assets' => [['asset_id' => 1721, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1722, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1724, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1725, 'condition' => 'bagus', 'location_id' => 175]]],
                    ['type_id' => 51, 'model_id' => 147, 'reasoning' => null, 'assets' => [['asset_id' => 1726, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2021-02-0007',
                'user_npk' => '023058',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1488, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2021-03-0001',
                'user_npk' => '022001',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-03-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1733, 'condition' => 'bagus', 'location_id' => 228]]],
                ],
            ],
            [
                'request_number' => '2021-03-0002',
                'user_npk' => '022020',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-03-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1734, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2022-07-0001',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Dipakai Melki Freeport',
                'start_date' => '2022-07-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => 'Dipakai Melki Freeport', 'assets' => [['asset_id' => 1806, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-07-0002',
                'user_npk' => '215078',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-07-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1805, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2022-08-0001',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1436, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0002',
                'user_npk' => '305517',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1799, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2022-08-0003',
                'user_npk' => '022005',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-24 00:00:00',
                'items' => [
                    ['type_id' => 70, 'model_id' => 512, 'reasoning' => null, 'assets' => [['asset_id' => 6345, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0004',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-24 00:00:00',
                'items' => [
                    ['type_id' => 63, 'model_id' => 470, 'reasoning' => null, 'assets' => [['asset_id' => 6289, 'condition' => 'bagus', 'location_id' => 151]]],
                ],
            ],
            [
                'request_number' => '2022-08-0005',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-25 00:00:00',
                'items' => [
                    ['type_id' => 62, 'model_id' => 424, 'reasoning' => null, 'assets' => [['asset_id' => 6171, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6172, 'condition' => 'bagus', 'location_id' => 114], ['asset_id' => 6173, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-08-0006',
                'user_npk' => '020036',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1779, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2022-08-0007',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 57, 'model_id' => 450, 'reasoning' => null, 'assets' => [['asset_id' => 6261, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0008',
                'user_npk' => '073746',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1795, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0009',
                'user_npk' => '114200',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1777, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0010',
                'user_npk' => '124281',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1796, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2022-08-0011',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Dipakai Diki Freeport',
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 129, 'reasoning' => 'Dipakai Diki Freeport', 'assets' => [['asset_id' => 1778, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0012',
                'user_npk' => '144472',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1781, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0013',
                'user_npk' => '194723',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1785, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2022-08-0014',
                'user_npk' => '194848',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1793, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0015',
                'user_npk' => '204996',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1794, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0016',
                'user_npk' => '063614',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1740, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2022-08-0018',
                'user_npk' => '104153',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1763, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0019',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Aldi Freeport Project; untuk Hery Firmanysah Freeport Project',
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 129, 'reasoning' => 'Untuk Aldi Freeport Project', 'assets' => [['asset_id' => 1745, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'untuk Hery Firmanysah Freeport Project', 'assets' => [['asset_id' => 1749, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0022',
                'user_npk' => '184708',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1738, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2022-08-0023',
                'user_npk' => '194829',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1767, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2022-08-0024',
                'user_npk' => '205002',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1755, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2022-09-0001',
                'user_npk' => '063675',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-09-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1650, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-10-0001',
                'user_npk' => '134391',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-10-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1348, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-10-0002',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Dipakai Ase',
                'start_date' => '2022-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'Dipakai Ase', 'assets' => [['asset_id' => 1815, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-10-0003',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-10-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1820, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-10-0004',
                'user_npk' => '184705',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-10-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1821, 'condition' => 'bagus', 'location_id' => 229]]],
                ],
            ],
            [
                'request_number' => '2022-11-0022',
                'user_npk' => '063679',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1356, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-12-0001',
                'user_npk' => '023061',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-12-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1825, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2022-12-0002',
                'user_npk' => '225163',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-12-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1823, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2022-12-0003',
                'user_npk' => '302417',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-12-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1828, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2022-12-0004',
                'user_npk' => '022020',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-12-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1834, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2023-01-0001',
                'user_npk' => '114229',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1812, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2023-01-0002',
                'user_npk' => '194787',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1789, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-01-0006',
                'user_npk' => '073775',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1430, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0007',
                'user_npk' => '083913',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2023-01-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 1405, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0016',
                'user_npk' => '033345',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 1833, 'condition' => 'bagus', 'location_id' => 136]]],
                ],
            ],
            [
                'request_number' => '2023-01-0018',
                'user_npk' => '083914',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1673, 'condition' => 'rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0020',
                'user_npk' => '124281',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 63, 'model_id' => 467, 'reasoning' => null, 'assets' => [['asset_id' => 6283, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2023-01-0021',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1824, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2023-01-0022',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1826, 'condition' => 'bagus', 'location_id' => 221]]],
                    ['type_id' => 62, 'model_id' => 429, 'reasoning' => null, 'assets' => [['asset_id' => 6175, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0024',
                'user_npk' => '130072',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1267, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0025',
                'user_npk' => '164600',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1786, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0029',
                'user_npk' => '194891',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1424, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0038',
                'user_npk' => '225152',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1693, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0039',
                'user_npk' => '300217',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1422, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0041',
                'user_npk' => '308818',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1760, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0043',
                'user_npk' => '313518',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1583, 'condition' => 'rusak', 'location_id' => 138], ['asset_id' => 1609, 'condition' => 'bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1818, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0046',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'untuk user MPS PHR Zona 4 di site',
                'start_date' => '2023-01-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => 'untuk user MPS PHR Zona 4 di site', 'assets' => [['asset_id' => 1835, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1836, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1837, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0047',
                'user_npk' => '225148',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1811, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2023-01-0049',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Iqbal Freeport; Bayu Iman Freeport',
                'start_date' => '2023-01-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'Iqbal Freeport', 'assets' => [['asset_id' => 1838, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'Bayu Iman Freeport', 'assets' => [['asset_id' => 1839, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-02-0001',
                'user_npk' => '104094',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-02-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1524, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-02-0002',
                'user_npk' => '225159',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-02-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1784, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-03-0001',
                'user_npk' => '124310',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-03-03 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1516, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-03-0002',
                'user_npk' => '033232',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-03-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1261, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0002',
                'user_npk' => '225164',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1390, 'condition' => 'bagus', 'location_id' => 151]]],
                ],
            ],
            [
                'request_number' => '2023-06-0003',
                'user_npk' => '022020',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 486, 'reasoning' => null, 'assets' => [['asset_id' => 6310, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0004',
                'user_npk' => '114229',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 485, 'reasoning' => null, 'assets' => [['asset_id' => 6309, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0005',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'MPS PHR; dipakai di site MPS PHR Zona',
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1843, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1846, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1847, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1850, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 60, 'model_id' => 408, 'reasoning' => 'dipakai di site MPS PHR Zona', 'assets' => [['asset_id' => 6139, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0006',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'MPS PHR',
                'start_date' => '2023-06-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1856, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1857, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1858, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1859, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1860, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1868, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0007',
                'user_npk' => '194795',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1865, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2023-07-0001',
                'user_npk' => '063688',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1874, 'condition' => 'bagus', 'location_id' => 226]]],
                ],
            ],
            [
                'request_number' => '2023-07-0002',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'MPS PHR',
                'start_date' => '2023-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1872, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-07-0003',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'User Freeport',
                'start_date' => '2023-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'User Freeport', 'assets' => [['asset_id' => 1869, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1873, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-07-0004',
                'user_npk' => '302616',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 1870, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2023-09-0001',
                'user_npk' => '120052',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-09-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1875, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2023-09-0002',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-09-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1876, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0001',
                'user_npk' => '305017',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-03 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1615, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2023-10-0002',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1878, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2023-10-0003',
                'user_npk' => '104103',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1437, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2023-10-0004',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => null, 'assets' => [['asset_id' => 1879, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0005',
                'user_npk' => '154565',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1439, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0007',
                'user_npk' => '235327',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1689, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2023-10-0008',
                'user_npk' => '235342',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1768, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2023-10-0009',
                'user_npk' => '225130',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-06 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1299, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0011',
                'user_npk' => '073833',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1403, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0012',
                'user_npk' => '104094',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1339, 'condition' => 'bagus', 'location_id' => 232]]],
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1882, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2023-10-0013',
                'user_npk' => '235253',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1416, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0015',
                'user_npk' => '235273',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1881, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2023-10-0017',
                'user_npk' => '235322',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'bagus', 'location_id' => 166]]],
                ],
            ],
            [
                'request_number' => '2023-10-0018',
                'user_npk' => '124330',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1284, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0019',
                'user_npk' => '134382',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1420, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0020',
                'user_npk' => '235273',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1304, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2023-10-0021',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Freeport',
                'start_date' => '2023-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => 'Untuk Freeport', 'assets' => [['asset_id' => 1677, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0022',
                'user_npk' => '124295',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Zona 4',
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Untuk Zona 4', 'assets' => [['asset_id' => 1887, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0023',
                'user_npk' => '134390',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1886, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2023-10-0024',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 65, 'model_id' => 482, 'reasoning' => null, 'assets' => [['asset_id' => 6305, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0025',
                'user_npk' => '300317',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1884, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2023-10-0026',
                'user_npk' => '308618',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1559, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0027',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Freeport',
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => 'Untuk Freeport', 'assets' => [['asset_id' => 1613, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-11-0001',
                'user_npk' => '110007',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-11-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1706, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2023-11-0002',
                'user_npk' => '235333',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-11-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1894, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2023-11-0003',
                'user_npk' => '124295',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Zona 4',
                'start_date' => '2023-11-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Untuk Zona 4', 'assets' => [['asset_id' => 1888, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1890, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1891, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-11-0004',
                'user_npk' => '140134',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Security Graha 1 RE',
                'start_date' => '2023-11-06 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Security Graha 1 RE', 'assets' => [['asset_id' => 1305, 'condition' => 'bagus', 'location_id' => 95]]],
                ],
            ],
            [
                'request_number' => '2023-11-0005',
                'user_npk' => '606718',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-11-06 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1338, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-01-0001',
                'user_npk' => '144472',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-02 00:00:00',
                'items' => [
                    ['type_id' => 105, 'model_id' => 381, 'reasoning' => null, 'assets' => [['asset_id' => 5991, 'condition' => 'bagus', 'location_id' => 174]]],
                ],
            ],
            [
                'request_number' => '2024-01-0002',
                'user_npk' => '022005',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-21 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 485, 'reasoning' => null, 'assets' => [['asset_id' => 6312, 'condition' => 'bagus', 'location_id' => 154]]],
                ],
            ],
            [
                'request_number' => '2024-01-0003',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-21 00:00:00',
                'items' => [
                    ['type_id' => 86, 'model_id' => 238, 'reasoning' => null, 'assets' => [['asset_id' => 2644, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => null, 'assets' => [['asset_id' => 5962, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0004',
                'user_npk' => '124310',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1901, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-01-0005',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1898, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1900, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0006',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1293, 'condition' => 'bagus', 'location_id' => 104]]],
                ],
            ],
            [
                'request_number' => '2024-01-0007',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1258, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-01-0008',
                'user_npk' => '023224',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1302, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-01-0009',
                'user_npk' => '032029',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1711, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2024-01-0010',
                'user_npk' => '033340',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1842, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-01-0011',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'dm',
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1661, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'dm', 'assets' => [['asset_id' => 1746, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2024-01-0012',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 147, 'reasoning' => null, 'assets' => [['asset_id' => 1719, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-01-0013',
                'user_npk' => '104140',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1406, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-01-0014',
                'user_npk' => '114190',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'pc process',
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'pc process', 'assets' => [['asset_id' => 1297, 'condition' => 'bagus', 'location_id' => 176]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1376, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-01-0015',
                'user_npk' => '124293',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1288, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2024-01-0017',
                'user_npk' => '154576',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1687, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2024-01-0023',
                'user_npk' => '194869',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1787, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-01-0025',
                'user_npk' => '215075',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1391, 'condition' => 'bagus', 'location_id' => 176]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1775, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-01-0026',
                'user_npk' => '225160',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1379, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-01-0027',
                'user_npk' => '225168',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1830, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-01-0028',
                'user_npk' => '303617',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1674, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-01-0029',
                'user_npk' => '033340',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 86, 'model_id' => 233, 'reasoning' => null, 'assets' => [['asset_id' => 2642, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0030',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 484, 'reasoning' => null, 'assets' => [['asset_id' => 6307, 'condition' => 'rusak', 'location_id' => 114], ['asset_id' => 6308, 'condition' => 'rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-01-0031',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 55, 'model_id' => 372, 'reasoning' => null, 'assets' => [['asset_id' => 5952, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5953, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5954, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5955, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5956, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5957, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5958, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5959, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5960, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 5961, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0032',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1442, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 60, 'model_id' => 409, 'reasoning' => null, 'assets' => [['asset_id' => 6140, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 65, 'model_id' => 482, 'reasoning' => null, 'assets' => [['asset_id' => 6304, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 69, 'model_id' => 487, 'reasoning' => null, 'assets' => [['asset_id' => 6311, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-02-0001',
                'user_npk' => '033031',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1577, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-02-0002',
                'user_npk' => '104103',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-15 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 488, 'reasoning' => null, 'assets' => [['asset_id' => 6314, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-02-0003',
                'user_npk' => '114236',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-15 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 488, 'reasoning' => null, 'assets' => [['asset_id' => 6313, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-02-0004',
                'user_npk' => '130096',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-15 00:00:00',
                'items' => [
                    ['type_id' => 62, 'model_id' => 425, 'reasoning' => null, 'assets' => [['asset_id' => 6176, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-02-0005',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-28 00:00:00',
                'items' => [
                    ['type_id' => 52, 'model_id' => 172, 'reasoning' => null, 'assets' => [['asset_id' => 2059, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-02-0006',
                'user_npk' => '124272',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-28 00:00:00',
                'items' => [
                    ['type_id' => 62, 'model_id' => 426, 'reasoning' => null, 'assets' => [['asset_id' => 6177, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-02-0007',
                'user_npk' => '235354',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1903, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-02-0008',
                'user_npk' => '235363',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1902, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0002',
                'user_npk' => '022005',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1906, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2024-03-0004',
                'user_npk' => '032227',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1907, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2024-03-0005',
                'user_npk' => '033340',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 57, 'model_id' => 454, 'reasoning' => null, 'assets' => [['asset_id' => 6262, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 57, 'model_id' => 461, 'reasoning' => null, 'assets' => [['asset_id' => 6263, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-03-0006',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1576, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0007',
                'user_npk' => '063679',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1289, 'condition' => 'bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2024-03-0008',
                'user_npk' => '094062',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1423, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0009',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1392, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-03-0010',
                'user_npk' => '114191',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2106, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-03-0011',
                'user_npk' => '114195',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC Software Compress',
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => 'PC Software Compress', 'assets' => [['asset_id' => 1254, 'condition' => 'bagus', 'location_id' => 140]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1283, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0012',
                'user_npk' => '124303',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1385, 'condition' => 'bagus', 'location_id' => 176]]],
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1904, 'condition' => 'bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2024-03-0013',
                'user_npk' => '124339',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2081, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0014',
                'user_npk' => '140134',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1349, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-03-0016',
                'user_npk' => '194855',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1911, 'condition' => 'bagus', 'location_id' => 230]]],
                ],
            ],
            [
                'request_number' => '2024-03-0017',
                'user_npk' => '204983',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1607, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-03-0018',
                'user_npk' => '215050',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1321, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-03-0019',
                'user_npk' => '225145',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1357, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-03-0021',
                'user_npk' => '235287',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1342, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0022',
                'user_npk' => '235309',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2104, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0024',
                'user_npk' => '235350',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1311, 'condition' => 'bagus', 'location_id' => 231], ['asset_id' => 1345, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-03-0025',
                'user_npk' => '235358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1541, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-03-0026',
                'user_npk' => '315118',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1322, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-03-0027',
                'user_npk' => '245368',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1699, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-03-0028',
                'user_npk' => '110014',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1912, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0029',
                'user_npk' => '114219',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1913, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0031',
                'user_npk' => '235335',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1732, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0001',
                'user_npk' => '124278',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1916, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2024-04-0002',
                'user_npk' => '245365',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1783, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0003',
                'user_npk' => '245376',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-01 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1312, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-04-0004',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC TRAINING',
                'start_date' => '2024-04-03 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC TRAINING', 'assets' => [['asset_id' => 1365, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0006',
                'user_npk' => '245370',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1730, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0008',
                'user_npk' => '194867',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1715, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2024-04-0009',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1435, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0010',
                'user_npk' => '104133',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1358, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0011',
                'user_npk' => '130072',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1303, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0012',
                'user_npk' => '134358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2079, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0013',
                'user_npk' => '134413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2097, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0014',
                'user_npk' => '194767',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1411, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0015',
                'user_npk' => '194768',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1337, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0016',
                'user_npk' => '194891',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1431, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0018',
                'user_npk' => '235281',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1756, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2024-04-0019',
                'user_npk' => '235324',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2090, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0020',
                'user_npk' => '235331',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1883, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0021',
                'user_npk' => '245369',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1644, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0022',
                'user_npk' => '315818',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2096, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0023',
                'user_npk' => '144495',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1635, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-04-0024',
                'user_npk' => '184705',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1686, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-04-0025',
                'user_npk' => '205016',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1712, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0026',
                'user_npk' => '215070',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1792, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-04-0027',
                'user_npk' => '235296',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1769, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-04-0028',
                'user_npk' => '300217',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2075, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0029',
                'user_npk' => '130090',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1866, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0030',
                'user_npk' => '245374',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1540, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-04-0031',
                'user_npk' => '033043',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1419, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0032',
                'user_npk' => '033232',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'WFA Rumah Indra',
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'WFA Rumah Indra', 'assets' => [['asset_id' => 1307, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-04-0033',
                'user_npk' => '124274',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1315, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-04-0035',
                'user_npk' => '194821',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1410, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0036',
                'user_npk' => '225164',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1343, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0037',
                'user_npk' => '306117',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1417, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-04-0038',
                'user_npk' => '184668',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1737, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0039',
                'user_npk' => '194829',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-25 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2078, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0041',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1773, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-05-0001',
                'user_npk' => '114191',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1594, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-05-0002',
                'user_npk' => '114195',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1651, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-05-0004',
                'user_npk' => '235280',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1703, 'condition' => 'bagus', 'location_id' => 224]]],
                ],
            ],
            [
                'request_number' => '2024-05-0005',
                'user_npk' => '235315',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1766, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-05-0007',
                'user_npk' => '245367',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1914, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-05-0008',
                'user_npk' => '205009',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-21 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2086, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-05-0009',
                'user_npk' => '235318',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1388, 'condition' => 'bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2024-06-0001',
                'user_npk' => '215050',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-03 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1428, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-06-0002',
                'user_npk' => '235266',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1797, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2024-06-0003',
                'user_npk' => '083914',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 142, 'reasoning' => null, 'assets' => [['asset_id' => 1664, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-06-0005',
                'user_npk' => '033043',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1714, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-06-0006',
                'user_npk' => '245390',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1753, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2024-07-0002',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-07-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1917, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-08-0001',
                'user_npk' => '308818',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-08-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1896, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-08-0002',
                'user_npk' => '245412',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-08-05 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1727, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2024-08-0003',
                'user_npk' => '154576',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-08-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1919, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2024-08-0004',
                'user_npk' => '235246',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-08-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1743, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-09-0001',
                'user_npk' => '194925',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1729, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-09-0002',
                'user_npk' => '245421',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1735, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-09-0003',
                'user_npk' => '245417',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1694, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-09-0004',
                'user_npk' => '114191',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6317, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 6318, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-09-0005',
                'user_npk' => '114236',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6315, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-09-0006',
                'user_npk' => '134376',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1934, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-09-0007',
                'user_npk' => '134460',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1938, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-09-0008',
                'user_npk' => '235246',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1935, 'condition' => 'bagus', 'location_id' => 229]]],
                ],
            ],
            [
                'request_number' => '2024-09-0009',
                'user_npk' => '245406',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1933, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-09-0010',
                'user_npk' => '302616',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-09-24 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6316, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-10-0002',
                'user_npk' => '194742',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-14 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1399, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-10-0003',
                'user_npk' => '245382',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1776, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-10-0004',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1889, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-11-0001',
                'user_npk' => '124272',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-11-08 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 490, 'reasoning' => null, 'assets' => [['asset_id' => 6319, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-11-0002',
                'user_npk' => '194825',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-11-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1940, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-11-0003',
                'user_npk' => '235352',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-11-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1628, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0001',
                'user_npk' => '083933',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1945, 'condition' => 'bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-12-0002',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 491, 'reasoning' => null, 'assets' => [['asset_id' => 6320, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-12-0003',
                'user_npk' => '110018',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1444, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-12-0004',
                'user_npk' => '194847',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1944, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2024-12-0005',
                'user_npk' => '235350',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1942, 'condition' => 'bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2024-12-0006',
                'user_npk' => '235352',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1943, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0007',
                'user_npk' => '215050',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-06 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1404, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-12-0008',
                'user_npk' => '235329',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1671, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-12-0009',
                'user_npk' => '215090',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1568, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2024-12-0010',
                'user_npk' => '245409',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1880, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0012',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1408, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-12-0013',
                'user_npk' => '205005',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1813, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2024-12-0014',
                'user_npk' => '245409',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1533, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0015',
                'user_npk' => '245385',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1592, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-12-0017',
                'user_npk' => '245417',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-17 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1400, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-12-0018',
                'user_npk' => '023013',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1551, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2024-12-0019',
                'user_npk' => '073775',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1294, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-12-0020',
                'user_npk' => '073865',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1290, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-12-0021',
                'user_npk' => '104153',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1971, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2024-12-0022',
                'user_npk' => '114236',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1946, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0023',
                'user_npk' => '134367',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1301, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2024-12-0024',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Ginanjar; al Mukafa',
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Ginanjar', 'assets' => [['asset_id' => 1969, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'al Mukafa', 'assets' => [['asset_id' => 1970, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-12-0025',
                'user_npk' => '215071',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1675, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-12-0027',
                'user_npk' => '300917',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1336, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-12-0028',
                'user_npk' => '235364',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1974, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0001',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1807, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-01-0002',
                'user_npk' => '235356',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1972, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0003',
                'user_npk' => '235361',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1973, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0004',
                'user_npk' => '245375',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1975, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0005',
                'user_npk' => '245383',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1977, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0006',
                'user_npk' => '245441',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1980, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0007',
                'user_npk' => '255476',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1692, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-01-0008',
                'user_npk' => '184678',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-15 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1306, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-01-0009',
                'user_npk' => '235324',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-15 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1443, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2025-01-0010',
                'user_npk' => '245384',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1978, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0012',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1981, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2025-01-0013',
                'user_npk' => '255488',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1355, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2025-01-0014',
                'user_npk' => '104099',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1509, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2025-01-0015',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-01-0016',
                'user_npk' => '104099',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1982, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-01-0017',
                'user_npk' => '245438',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1829, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-01-0018',
                'user_npk' => '255486',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1324, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-01-0019',
                'user_npk' => '255489',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1367, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-02-0001',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC HYSYS',
                'start_date' => '2025-02-07 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC HYSYS', 'assets' => [['asset_id' => 1278, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-02-0002',
                'user_npk' => '245464',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1751, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2025-02-0003',
                'user_npk' => '032227',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-11 00:00:00',
                'items' => [
                    ['type_id' => 62, 'model_id' => 427, 'reasoning' => null, 'assets' => [['asset_id' => 6180, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2025-02-0004',
                'user_npk' => '255494',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1991, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-02-0005',
                'user_npk' => '134370',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1723, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-02-0006',
                'user_npk' => '255492',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1742, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2025-02-0007',
                'user_npk' => '255490',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-14 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1350, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2025-02-0008',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Jogja RE 2; Di Jogja RE 2',
                'start_date' => '2025-02-15 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Jogja RE 2', 'assets' => [['asset_id' => 1286, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1414, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Di Jogja RE 2', 'assets' => [['asset_id' => 1329, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1397, 'condition' => 'bagus', 'location_id' => 215], ['asset_id' => 1401, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0009',
                'user_npk' => '154576',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Digunakan Personil PKL',
                'start_date' => '2025-02-15 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Digunakan Personil PKL', 'assets' => [['asset_id' => 1371, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2025-02-0010',
                'user_npk' => '114191',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1750, 'condition' => 'bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2025-02-0011',
                'user_npk' => '134413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Di Rumah',
                'start_date' => '2025-02-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Di Rumah', 'assets' => [['asset_id' => 1386, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0013',
                'user_npk' => '255491',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1678, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2025-02-0014',
                'user_npk' => '134362',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1928, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-02-0015',
                'user_npk' => '190171',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1680, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0016',
                'user_npk' => '073833',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1561, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-02-0017',
                'user_npk' => '194767',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1623, 'condition' => 'bagus', 'location_id' => 121]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1758, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-02-0018',
                'user_npk' => '063680',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1573, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0019',
                'user_npk' => '114200',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1772, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2025-03-0001',
                'user_npk' => '194889',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-03 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1929, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-03-0002',
                'user_npk' => '255508',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-10 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1313, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2025-03-0003',
                'user_npk' => '194889',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1570, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-03-0004',
                'user_npk' => '124281',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 162, 'reasoning' => null, 'assets' => [['asset_id' => 1993, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-03-0005',
                'user_npk' => '255507',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1893, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-03-0006',
                'user_npk' => '309018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1995, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2025-03-0007',
                'user_npk' => '194786',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1994, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-03-0008',
                'user_npk' => '053507',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-26 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1378, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-04-0001',
                'user_npk' => '255529',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1764, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2025-04-0002',
                'user_npk' => '305017',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 2000, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-05-0001',
                'user_npk' => '245373',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1512, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-05-0002',
                'user_npk' => '307018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1931, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-05-0003',
                'user_npk' => '023091',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2946, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0004',
                'user_npk' => '104133',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2953, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0005',
                'user_npk' => '184678',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2943, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0006',
                'user_npk' => '194820',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2948, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0007',
                'user_npk' => '194891',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2947, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0008',
                'user_npk' => '204983',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2935, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0010',
                'user_npk' => '245471SE',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2941, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0011',
                'user_npk' => '300217',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2930, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-05-0012',
                'user_npk' => '073775',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-20 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2785, 'condition' => 'bagus', 'location_id' => 243]]],
                ],
            ],
            [
                'request_number' => '2025-05-0013',
                'user_npk' => '083898',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-20 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2944, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0014',
                'user_npk' => '114175',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-20 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2951, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0015',
                'user_npk' => '154574',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-20 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2955, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0016',
                'user_npk' => '194767',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-20 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2952, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0017',
                'user_npk' => '245417',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-21 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2814, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-05-0018',
                'user_npk' => '255476',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-21 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2806, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-05-0019',
                'user_npk' => '255531',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1621, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2025-05-0020',
                'user_npk' => '053573',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2787, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-05-0021',
                'user_npk' => '073749',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3423, 'condition' => 'bagus', 'location_id' => 224]]],
                ],
            ],
            [
                'request_number' => '2025-05-0022',
                'user_npk' => '114191',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2940, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0023',
                'user_npk' => '154576',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2716, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2025-05-0024',
                'user_npk' => '205009',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3630, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-05-0025',
                'user_npk' => '215050',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2794, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-05-0026',
                'user_npk' => '225152',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2714, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2025-05-0027',
                'user_npk' => '235280',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3422, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-05-0028',
                'user_npk' => '235325',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2937, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0029',
                'user_npk' => '255529',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3629, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-05-0030',
                'user_npk' => '255530',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-23 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3628, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-06-0001',
                'user_npk' => '114236',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2835, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0002',
                'user_npk' => '130096',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2837, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0003',
                'user_npk' => '134370',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2816, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0004',
                'user_npk' => '184708',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2828, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0005',
                'user_npk' => '194757',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 2840, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0006',
                'user_npk' => '194825',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2832, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0007',
                'user_npk' => '235348',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2830, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0008',
                'user_npk' => '235354',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2827, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0009',
                'user_npk' => '235355',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2831, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0010',
                'user_npk' => '235363',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2805, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0014',
                'user_npk' => '245438',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2838, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0015',
                'user_npk' => '308818',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4454, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0016',
                'user_npk' => '314018',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2836, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0017',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Di PHR JP',
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'Di PHR JP', 'assets' => [['asset_id' => 2006, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-06-0018',
                'user_npk' => '194778',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3430, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2025-06-0019',
                'user_npk' => '205002',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3441, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2025-06-0022',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PHR JP',
                'start_date' => '2025-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 2007, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-06-0023',
                'user_npk' => '184697',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1992, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-07-0001',
                'user_npk' => '114229',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-07-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1663, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2025-07-0002',
                'user_npk' => '255543',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1716, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2025-07-0003',
                'user_npk' => '255545',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-07-07 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1871, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2025-07-0004',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PHR JP',
                'start_date' => '2025-07-21 00:00:00',
                'items' => [
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 5968, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-07-0005',
                'user_npk' => '255544',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-07-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1802, 'condition' => 'bagus', 'location_id' => 230]]],
                ],
            ],
            [
                'request_number' => '2025-08-0001',
                'user_npk' => '194747',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-01 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1273, 'condition' => 'bagus', 'location_id' => 139], ['asset_id' => 1433, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1445, 'condition' => 'bagus', 'location_id' => 120]]],
                    ['type_id' => 55, 'model_id' => 367, 'reasoning' => null, 'assets' => [['asset_id' => 5969, 'condition' => 'bagus', 'location_id' => 120], ['asset_id' => 5970, 'condition' => 'bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2025-08-0002',
                'user_npk' => '114200',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1565, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-08-0003',
                'user_npk' => '245461',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 164, 'reasoning' => null, 'assets' => [['asset_id' => 2008, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2025-08-0004',
                'user_npk' => '255562',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1885, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-08-0005',
                'user_npk' => '255559',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1788, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-08-0006',
                'user_npk' => '083913',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-08-29 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1446, 'condition' => 'bagus', 'location_id' => 232]]],
                    ['type_id' => 55, 'model_id' => 367, 'reasoning' => null, 'assets' => [['asset_id' => 5971, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-09-0001',
                'user_npk' => '114191',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'FREEPORT',
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 163, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2004, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-09-0002',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PHR JP',
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 1754, 'condition' => 'bagus', 'location_id' => 215]]],
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 5967, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-09-0003',
                'user_npk' => '194778',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1927, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-09-0004',
                'user_npk' => '245413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1761, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2025-09-0005',
                'user_npk' => '245425',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1932, 'condition' => 'bagus', 'location_id' => 230]]],
                ],
            ],
            [
                'request_number' => '2025-09-0006',
                'user_npk' => '255475',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1810, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2025-09-0007',
                'user_npk' => '255508',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1939, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2025-09-0008',
                'user_npk' => '255513',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1782, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2025-10-0001',
                'user_npk' => '255577',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1537, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-10-0002',
                'user_npk' => '114195',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1996, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0003',
                'user_npk' => '184679',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1682, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-10-0004',
                'user_npk' => '225160',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1655, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0005',
                'user_npk' => '225173',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1354, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0006',
                'user_npk' => '245402',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1634, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0007',
                'user_npk' => '255481',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1567, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0008',
                'user_npk' => '255500FI',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'FREEPORT',
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2010, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0009',
                'user_npk' => '255569',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1757, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-10-0010',
                'user_npk' => '255573FI',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'FREEPORT',
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2009, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0011',
                'user_npk' => '255580',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1897, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-10-0012',
                'user_npk' => '255571',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1362, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0013',
                'user_npk' => '255581',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1320, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-10-0014',
                'user_npk' => '225168',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-31 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4142, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-12-0002',
                'user_npk' => '023013',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-12-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1966, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-01-0003',
                'user_npk' => '205009',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1448, 'condition' => 'bagus', 'location_id' => 121]]],
                    ['type_id' => 55, 'model_id' => 373, 'reasoning' => null, 'assets' => [['asset_id' => 5974, 'condition' => 'bagus', 'location_id' => 121], ['asset_id' => 5975, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-01-0004',
                'user_npk' => '235287',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1447, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-01-0005',
                'user_npk' => '245423',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1808, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0006',
                'user_npk' => '255578',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1557, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0007',
                'user_npk' => '245423',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1620, 'condition' => 'bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2026-01-0008',
                'user_npk' => '020036',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2797, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4698, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0009',
                'user_npk' => '033340',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2786, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3905, 'condition' => 'bagus', 'location_id' => 223], ['asset_id' => 4064, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 5006, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0010',
                'user_npk' => '053573',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 5003, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0011',
                'user_npk' => '124278',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5044, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0012',
                'user_npk' => '130090',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2796, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 5000, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0013',
                'user_npk' => '144472',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3972, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0014',
                'user_npk' => '194757',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1923, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0015',
                'user_npk' => '194889',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5048, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0016',
                'user_npk' => '215050',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 5002, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0017',
                'user_npk' => '215078',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5049, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0018',
                'user_npk' => '225154',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2815, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4008, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0019',
                'user_npk' => '225163',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5053, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0020',
                'user_npk' => '235315',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2823, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0021',
                'user_npk' => '235361',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 5005, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0022',
                'user_npk' => '245417',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4033, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4626, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0023',
                'user_npk' => '255521',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1999, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-01-0024',
                'user_npk' => '255562',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5051, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0025',
                'user_npk' => '255578',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4704, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0026',
                'user_npk' => '300317',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1997, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-01-0027',
                'user_npk' => '306117',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2665, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0028',
                'user_npk' => '606718',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2664, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3896, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4697, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-01-0029',
                'user_npk' => '134362',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1937, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-01-0030',
                'user_npk' => '245365',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-21 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2798, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-01-0031',
                'user_npk' => '255587',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1949, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-01-0032',
                'user_npk' => '022020',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3476, 'condition' => 'bagus', 'location_id' => 137]]],
                    ['type_id' => 4, 'model_id' => 279, 'reasoning' => null, 'assets' => [['asset_id' => 4393, 'condition' => 'bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5039, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-01-0033',
                'user_npk' => '032029',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3474, 'condition' => 'bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 297, 'reasoning' => null, 'assets' => [['asset_id' => 5047, 'condition' => 'bagus', 'location_id' => 246]]],
                ],
            ],
            [
                'request_number' => '2026-01-0034',
                'user_npk' => '114229',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3467, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-01-0035',
                'user_npk' => '134408',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3465, 'condition' => 'bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 297, 'reasoning' => null, 'assets' => [['asset_id' => 5045, 'condition' => 'bagus', 'location_id' => 174]]],
                ],
            ],
            [
                'request_number' => '2026-01-0036',
                'user_npk' => '300317',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3475, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-01-0037',
                'user_npk' => '7921166',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-01-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 2012, 'condition' => 'bagus', 'location_id' => 155]]],
                ],
            ],
            [
                'request_number' => '2026-02-0004',
                'user_npk' => '140133',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1646, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-02-0005',
                'user_npk' => '225171',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1959, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-02-0006',
                'user_npk' => '245386',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1684, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1948, 'condition' => 'bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2026-02-0007',
                'user_npk' => '032029',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 2013, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-02-0008',
                'user_npk' => '235309',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1988, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-02-0010',
                'user_npk' => '245438',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-23 00:00:00',
                'items' => [
                    ['type_id' => 60, 'model_id' => 410, 'reasoning' => null, 'assets' => [['asset_id' => 6141, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-02-0011',
                'user_npk' => '255522',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 2003, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-02-0012',
                'user_npk' => '255480',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1862, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-03-0002',
                'user_npk' => '104103',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1990, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-03-0003',
                'user_npk' => '255514',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1864, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2026-03-0004',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-05 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1848, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-03-0005',
                'user_npk' => '124330',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1849, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-03-0006',
                'user_npk' => '315118',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1877, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-03-0007',
                'user_npk' => '134358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1851, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-03-0008',
                'user_npk' => '114175',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1853, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-03-0009',
                'user_npk' => '130072',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1986, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-03-0010',
                'user_npk' => '073775',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-17 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3640, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0003',
                'user_npk' => '255585',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1844, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0004',
                'user_npk' => '063706',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1625, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0005',
                'user_npk' => '265610',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1852, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0006',
                'user_npk' => '255592',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1861, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0007',
                'user_npk' => '255495',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Asset Di Freeport',
                'start_date' => '2026-04-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => 'Asset Di Freeport', 'assets' => [['asset_id' => 1580, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-04-0008',
                'user_npk' => '255585',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1752, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2026-04-0009',
                'user_npk' => '083913',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1425, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0011',
                'user_npk' => '255486',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1854, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0012',
                'user_npk' => '255488',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1547, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1855, 'condition' => 'bagus', 'location_id' => 245], ['asset_id' => 1985, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0013',
                'user_npk' => '265603',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1418, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0014',
                'user_npk' => '265609',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1369, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0015',
                'user_npk' => '265611',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2105, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0016',
                'user_npk' => '265612',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1331, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0017',
                'user_npk' => '265623',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1279, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0018',
                'user_npk' => '265625',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1353, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0019',
                'user_npk' => '265626',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1327, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0020',
                'user_npk' => '255495',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1840, 'condition' => 'bagus', 'location_id' => 243]]],
                ],
            ],
            [
                'request_number' => '2026-05-0003',
                'user_npk' => '255583',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1908, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-05-0004',
                'user_npk' => '245376',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-05 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1845, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-05-0005',
                'user_npk' => '265630',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-05 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1892, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-05-0006',
                'user_npk' => '023058',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2014, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-05-0007',
                'user_npk' => '225154',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1791, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 165, 'reasoning' => null, 'assets' => [['asset_id' => 2016, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-05-0008',
                'user_npk' => '033232',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1683, 'condition' => 'bagus', 'location_id' => 221]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1867, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-05-0009',
                'user_npk' => '235330',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1575, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1759, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2026-05-0010',
                'user_npk' => '245374',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1924, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-05-0011',
                'user_npk' => '104136',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1899, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2017, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-05-0012',
                'user_npk' => '124293',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1798, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2019, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-05-0013',
                'user_npk' => '130096',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1731, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2018, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-05-0014',
                'user_npk' => '205002',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 2015, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2026-05-0015',
                'user_npk' => '235264',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 163, 'reasoning' => null, 'assets' => [['asset_id' => 2005, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-05-0018',
                'user_npk' => '134391',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1920, 'condition' => 'bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2026-07-0003',
                'user_npk' => '255537',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-03 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1688, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1930, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2026-07-0004',
                'user_npk' => '265641',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-03 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1549, 'condition' => 'bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2026-07-0006',
                'user_npk' => '020036',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-15 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3661, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-07-0007',
                'user_npk' => '245385',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-15 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3652, 'condition' => 'bagus', 'location_id' => 121], ['asset_id' => 3653, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-07-0008',
                'user_npk' => '265656',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1335, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2026-08-0004',
                'user_npk' => '184708',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2025, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-08-0005',
                'user_npk' => '023224',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-07 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1341, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-08-0006',
                'user_npk' => '194821',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-10 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1698, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1936, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-08-0007',
                'user_npk' => '265664',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-11 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1375, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-08-0008',
                'user_npk' => '134370',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Lokasi FREEPORT',
                'start_date' => '2026-08-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'Lokasi FREEPORT', 'assets' => [['asset_id' => 2026, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-08-0009',
                'user_npk' => '194768',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1956, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-08-0010',
                'user_npk' => '265660',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1636, 'condition' => 'bagus', 'location_id' => 230]]],
                ],
            ],
            [
                'request_number' => '2026-08-0011',
                'user_npk' => '265663',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1771, 'condition' => 'bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2026-08-0012',
                'user_npk' => '265665',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1800, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-08-0013',
                'user_npk' => '114220',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => null, 'assets' => [['asset_id' => 2028, 'condition' => 'bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-08-0014',
                'user_npk' => '194786',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => 'MAGANG PIPING',
                'start_date' => '2026-08-20 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'MAGANG PIPING', 'assets' => [['asset_id' => 1427, 'condition' => 'bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2026-08-0015',
                'user_npk' => '225171',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1519, 'condition' => 'bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1643, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2026-08-0016',
                'user_npk' => '063675',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2027, 'condition' => 'bagus', 'location_id' => 136]]],
                ],
            ],
            [
                'request_number' => '2026-08-0017',
                'user_npk' => '083898',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-08-31 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1449, 'condition' => 'bagus', 'location_id' => 121]]],
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2074, 'condition' => 'rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2026-09-0003',
                'user_npk' => '265629',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1921, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-09-0004',
                'user_npk' => '265666',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1653, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2026-09-0005',
                'user_npk' => '300917',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1976, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2026-09-0006',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-08 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1441, 'condition' => 'bagus', 'location_id' => 229]]],
                ],
            ],
            [
                'request_number' => '2026-09-0007',
                'user_npk' => '235358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1770, 'condition' => 'bagus', 'location_id' => 225]]],
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1790, 'condition' => 'bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2026-09-0008',
                'user_npk' => '265655',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2030, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2026-09-0009',
                'user_npk' => '265667',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-08 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1368, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-09-0010',
                'user_npk' => '104140',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-10 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1440, 'condition' => 'bagus', 'location_id' => 154]]],
                ],
            ],
            [
                'request_number' => '2026-09-0011',
                'user_npk' => '073866',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1744, 'condition' => 'bagus', 'location_id' => 117]]],
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2029, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-09-0012',
                'user_npk' => '235306',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1925, 'condition' => 'bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-09-0013',
                'user_npk' => '235278',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1863, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-09-0014',
                'user_npk' => '265640',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 165, 'reasoning' => null, 'assets' => [['asset_id' => 2032, 'condition' => 'bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2026-09-0015',
                'user_npk' => '265664',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2031, 'condition' => 'bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-09-0016',
                'user_npk' => '265639',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2033, 'condition' => 'bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2026-09-0017',
                'user_npk' => '245409',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1822, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-09-0018',
                'user_npk' => '235355',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 2011, 'condition' => 'bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-09-0019',
                'user_npk' => '255598',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1633, 'condition' => 'bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2026-10-0007',
                'user_npk' => '265626',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 132, 'reasoning' => null, 'assets' => [['asset_id' => 1553, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-10-0008',
                'user_npk' => '265658',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1950, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-10-0009',
                'user_npk' => '235303',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2034, 'condition' => 'bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2026-10-0010',
                'user_npk' => '265636',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1926, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-10-0011',
                'user_npk' => '194768',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-15 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3665, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-10-0012',
                'user_npk' => '194711',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1922, 'condition' => 'bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-10-0013',
                'user_npk' => '265671',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1801, 'condition' => 'bagus', 'location_id' => 229]]],
                ],
            ],
            [
                'request_number' => '2026-10-0014',
                'user_npk' => '255490',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-26 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 3435, 'condition' => 'bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-10-0015',
                'user_npk' => '094081',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2035, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-10-0016',
                'user_npk' => '124264',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2039, 'condition' => 'bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2026-10-0017',
                'user_npk' => '194925',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1638, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-10-0018',
                'user_npk' => '235253',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1814, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-10-0019',
                'user_npk' => '265668',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1748, 'condition' => 'bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-11-0007',
                'user_npk' => '104103',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-11-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 2040, 'condition' => 'bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2026-11-0008',
                'user_npk' => '245368',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-11-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2041, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-11-0009',
                'user_npk' => '255543',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-11-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2042, 'condition' => 'bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-12-0001',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-12-01 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2036, 'condition' => 'bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2026-12-0002',
                'user_npk' => '245365',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-12-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 2044, 'condition' => 'bagus', 'location_id' => 138]]],
                ],
            ],
        ];

        $employeeRows = DB::connection('user_hris')
            ->table('hrd_employee')
            ->select(['id', 'employee_id', 'employee_name', 'orgchart_id', 'active'])
            ->orderByDesc('active')
            ->orderBy('id')
            ->get();

        $employeesByNpk = [];
        foreach ($employeeRows as $emp) {
            $npk = trim((string) ($emp->employee_id ?? ''));
            if ($npk !== '' && !isset($employeesByNpk[$npk])) {
                $employeesByNpk[$npk] = $emp;
            }
        }

        $fallbackAdmin = null;
        foreach (['225164', '053573', '255578', '130090', '306117'] as $candidateNpk) {
            if (isset($employeesByNpk[$candidateNpk])) {
                $fallbackAdmin = $employeesByNpk[$candidateNpk];
                break;
            }
        }
        if ($fallbackAdmin === null && !empty($employeeRows)) {
            $fallbackAdmin = $employeeRows->first();
        }

        $existingReqNumbers = [];
        $monthSeq = [];
        foreach (DB::table('requests')->pluck('request_number') as $rn) {
            $rnStr = (string) $rn;
            $existingReqNumbers[$rnStr] = true;
            if (preg_match('/^(\d{4}-\d{2}-)(\d+)$/', $rnStr, $matches)) {
                $prefix = $matches[1];
                $seqVal = (int) $matches[2];
                if ($seqVal > ($monthSeq[$prefix] ?? 0)) {
                    $monthSeq[$prefix] = $seqVal;
                }
            }
        }

        $activeFulfilledAssets = [];
        foreach (
            DB::table('request_fulfillments')
                ->whereNull('return_id')
                ->whereNull('opname_transfer_from_at')
                ->whereNotNull('asset_id')
                ->pluck('asset_id') as $aid
        ) {
            $activeFulfilledAssets[(int) $aid] = true;
        }

        $existingAssets = [];
        foreach (DB::table('assets')->pluck('id') as $aid) {
            $existingAssets[(int) $aid] = true;
        }

        $seededRequests = 0;
        $seededAssets = 0;
        $skippedAlreadyActive = 0;
        $skippedMissingUser = 0;
        $skippedInactiveUser = 0;
        $nullOrgCount = 0;
        $reassignedNumberCount = 0;

        DB::transaction(function () use (
            $records,
            $employeesByNpk,
            $fallbackAdmin,
            &$existingReqNumbers,
            &$monthSeq,
            &$activeFulfilledAssets,
            $existingAssets,
            &$seededRequests,
            &$seededAssets,
            &$skippedAlreadyActive,
            &$skippedMissingUser,
            &$skippedInactiveUser,
            &$nullOrgCount,
            &$reassignedNumberCount
        ) {
            $adminConfirmBatch = [];
            $statusLogBatch = [];
            $lifecycleBatch = [];

            foreach ($records as $req) {
                $filteredItems = [];
                foreach ($req['items'] as $item) {
                    $filteredAssets = [];
                    foreach ($item['assets'] as $assetInfo) {
                        $aid = (int) $assetInfo['asset_id'];
                        if (!isset($existingAssets[$aid]) || isset($activeFulfilledAssets[$aid])) {
                            $skippedAlreadyActive++;
                            continue;
                        }
                        $filteredAssets[] = $assetInfo;
                    }
                    if (!empty($filteredAssets)) {
                        $filteredItems[] = [
                            'type_id' => $item['type_id'],
                            'model_id' => $item['model_id'],
                            'reasoning' => $item['reasoning'],
                            'assets' => $filteredAssets,
                        ];
                    }
                }

                if (empty($filteredItems)) {
                    continue;
                }

                $assignee = $employeesByNpk[$req['user_npk']] ?? null;
                if ($assignee === null) {
                    $skippedMissingUser++;
                    $this->command?->warn("ActualActiveRequestSeeder: Skipping {$req['request_number']} - employee_id {$req['user_npk']} not found in USER_HRIS.hrd_employee.");
                    continue;
                }
                if ((int) ($assignee->active ?? 0) !== 1) {
                    $skippedInactiveUser++;
                    $this->command?->warn("ActualActiveRequestSeeder: Skipping {$req['request_number']} - employee_id {$req['user_npk']} is inactive (active != 1) in USER_HRIS.hrd_employee.");
                    continue;
                }

                $userId = (int) $assignee->id;
                $userName = trim((string) ($assignee->employee_name ?? '-')) ?: '-';
                $orgId = $assignee->orgchart_id !== null ? (int) $assignee->orgchart_id : null;
                if ($orgId === null) {
                    $nullOrgCount++;
                }

                $adminEmp = $employeesByNpk[$req['admin_npk']] ?? $fallbackAdmin;
                $adminId = $adminEmp !== null ? (int) $adminEmp->id : $userId;

                $requestNumber = $req['request_number'];
                if (isset($existingReqNumbers[$requestNumber])) {
                    $lastDash = strrpos($requestNumber, '-');
                    $prefix = $lastDash !== false ? substr($requestNumber, 0, $lastDash + 1) : substr($requestNumber, 0, 8);
                    $seq = ($monthSeq[$prefix] ?? 0) + 1;
                    while (isset($existingReqNumbers[$prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT)])) {
                        $seq++;
                    }
                    $monthSeq[$prefix] = $seq;
                    $requestNumber = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
                    $reassignedNumberCount++;
                }
                $existingReqNumbers[$requestNumber] = true;

                $startDate = $req['start_date'];
                $isSt = $req['req_type'] === 'st';
                $newAssetStatus = $isSt ? 'dipinjam_st' : 'di_assign_lt';
                $lifecycleActionType = $isSt ? 'peminjaman' : 'assignment';
                $actionTypeLabel = $isSt ? 'Peminjaman (ST)' : 'Assignment (LT)';
                $defaultNote = $isSt
                    ? 'Peminjaman manual (ST) dikonfirmasi oleh Admin'
                    : 'Assignment manual (LT) dikonfirmasi oleh Admin';
                $confirmNote = $req['reasoning'] ?? $defaultNote;

                $requestId = DB::table('requests')->insertGetId([
                    'uuid' => (string) Str::uuid7(),
                    'request_number' => $requestNumber,
                    'user_id' => $userId,
                    'approver_id' => null,
                    'utilization' => 'corporate',
                    'org_id' => $orgId,
                    'project_id' => null,
                    'reasoning' => $req['reasoning'],
                    'form_url' => null,
                    'status' => 'borrow',
                    'origin' => 'manual',
                    'opname_id' => null,
                    'created_at' => $startDate,
                    'updated_at' => $startDate,
                ]);

                foreach ($filteredItems as $item) {
                    $requestItemId = DB::table('request_items')->insertGetId([
                        'request_id' => $requestId,
                        'type_id' => $item['type_id'],
                        'model_id' => $item['model_id'],
                        'quantity_requested' => count($item['assets']),
                        'start_date' => $startDate,
                        'end_date' => null,
                        'reasoning' => $item['reasoning'],
                        'status' => 'fulfilled',
                        'created_at' => $startDate,
                        'updated_at' => $startDate,
                    ]);

                    $effectiveReasoning = $item['reasoning'] ?? $req['reasoning'];
                    $catatanPart = !empty($effectiveReasoning)
                        ? ' Catatan: ' . rtrim((string) $effectiveReasoning, '.') . '.'
                        : '';
                    $lifecycleNote = "{$actionTypeLabel} {$requestNumber} untuk {$userName} ({$req['user_npk']}).{$catatanPart}";

                    foreach ($item['assets'] as $assetInfo) {
                        $assetId = (int) $assetInfo['asset_id'];

                        $fulfillmentId = DB::table('request_fulfillments')->insertGetId([
                            'request_item_id' => $requestItemId,
                            'asset_id' => $assetId,
                            'lot_id' => null,
                            'handover_id' => null,
                            'opname_transfer_to_at' => null,
                            'return_id' => null,
                            'opname_transfer_from_at' => null,
                            'quantity_fulfilled' => 1,
                            'assigned_at' => $startDate,
                            'created_at' => $startDate,
                            'updated_at' => $startDate,
                        ]);

                        DB::table('asset_lifecycles')
                            ->where('asset_id', $assetId)
                            ->whereNull('end_date')
                            ->update(['end_date' => $startDate]);

                        $lifecycleBatch[] = [
                            'asset_id' => $assetId,
                            'request_id' => $requestId,
                            'fulfillment_id' => $fulfillmentId,
                            'action_type' => $lifecycleActionType,
                            'status' => $newAssetStatus,
                            'condition' => $assetInfo['condition'],
                            'location_id' => $assetInfo['location_id'],
                            'start_date' => $startDate,
                            'end_date' => null,
                            'actor_id' => $userId,
                            'note' => $lifecycleNote,
                            'previous_state' => json_encode(['status' => 'tersedia'], JSON_UNESCAPED_UNICODE),
                            'new_state' => json_encode([
                                'status' => $newAssetStatus,
                                'borrower_id' => $userId,
                                'request_number' => $requestNumber,
                            ], JSON_UNESCAPED_UNICODE),
                        ];

                        $activeFulfilledAssets[$assetId] = true;
                        $seededAssets++;
                    }
                }

                $adminConfirmBatch[] = [
                    'request_id' => $requestId,
                    'admin_id' => $adminId,
                    'action' => 'confirm',
                    'note' => $confirmNote,
                    'decided_at' => $startDate,
                    'created_at' => $startDate,
                    'updated_at' => $startDate,
                ];

                $statusLogBatch[] = [
                    'request_id' => $requestId,
                    'status_from' => 'draft',
                    'status_to' => 'borrow',
                    'changed_by' => $adminId,
                    'note' => $confirmNote,
                    'created_at' => $startDate,
                ];

                $seededRequests++;
            }

            foreach (array_chunk($adminConfirmBatch, 100) as $chunk) {
                DB::table('request_admin_confirmations')->insert($chunk);
            }

            foreach (array_chunk($statusLogBatch, 100) as $chunk) {
                DB::table('request_status_logs')->insert($chunk);
            }

            foreach (array_chunk($lifecycleBatch, 100) as $chunk) {
                DB::table('asset_lifecycles')->insert($chunk);
            }
        });

        $this->command?->info("ActualActiveRequestSeeder: Seeded {$seededRequests} request(s) covering {$seededAssets} asset(s).");
        if ($skippedAlreadyActive > 0) {
            $this->command?->info("ActualActiveRequestSeeder: Skipped {$skippedAlreadyActive} already-active/missing asset(s).");
        }
        if ($skippedMissingUser > 0) {
            $this->command?->warn("ActualActiveRequestSeeder: Skipped {$skippedMissingUser} request(s) due to missing USER_HRIS employee.");
        }
        if ($skippedInactiveUser > 0) {
            $this->command?->warn("ActualActiveRequestSeeder: Skipped {$skippedInactiveUser} request(s) due to inactive USER_HRIS employee (active != 1).");
        }
        if ($nullOrgCount > 0) {
            $this->command?->warn("ActualActiveRequestSeeder: {$nullOrgCount} seeded request(s) have null org_id (employee orgchart_id is null in USER_HRIS).");
        }
        if ($reassignedNumberCount > 0) {
            $this->command?->warn("ActualActiveRequestSeeder: Reassigned {$reassignedNumberCount} request_number(s) to avoid collision with existing requests.");
        }
    }
}
