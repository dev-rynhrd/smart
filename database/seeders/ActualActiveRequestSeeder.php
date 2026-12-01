<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ActualActiveRequestSeeder extends Seeder
{
    /**
     * Run the migrated active Assignment (LT) and Borrowing (ST) request seeds from AMS.
     * Total requests: 604 (733 active assets)
     */
    public function run(): void
    {
        $records = [
            [
                'request_number' => '2018-07-0001',
                'user_npk' => '083943',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1074, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0002',
                'user_npk' => '094081',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 998, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0003',
                'user_npk' => '104136',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 102, 'reasoning' => null, 'assets' => [['asset_id' => 1111, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0004',
                'user_npk' => '124274',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1024, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0005',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1059, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0006',
                'user_npk' => '124303',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1002, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0007',
                'user_npk' => '130090',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1016, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0008',
                'user_npk' => '134390',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-04 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 100, 'reasoning' => null, 'assets' => [['asset_id' => 1140, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0009',
                'user_npk' => '154565',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-06 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2081, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0010',
                'user_npk' => '043585',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1501, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2018-07-0011',
                'user_npk' => '063688',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-07-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1506, 'condition' => 'Rusak', 'location_id' => 77]]],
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
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2072, 'condition' => 'Bagus', 'location_id' => 77]]],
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
                    ['type_id' => 50, 'model_id' => 99, 'reasoning' => null, 'assets' => [['asset_id' => 1125, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0003',
                'user_npk' => '083943',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1004, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0004',
                'user_npk' => '114219',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1032, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0005',
                'user_npk' => '124330',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 92, 'reasoning' => null, 'assets' => [['asset_id' => 1089, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0006',
                'user_npk' => '134413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2069, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2019-02-0007',
                'user_npk' => '134460',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1274, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2019-02-0008',
                'user_npk' => '144495',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1062, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0009',
                'user_npk' => '154574',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2071, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0010',
                'user_npk' => '184708',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1015, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0011',
                'user_npk' => '300317',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 993, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0012',
                'user_npk' => '307018',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 99, 'reasoning' => null, 'assets' => [['asset_id' => 1127, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0013',
                'user_npk' => '308618',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1164, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0014',
                'user_npk' => '309018',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1282, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2019-02-0015',
                'user_npk' => '022001',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'PC digunakan Shofia',
                'start_date' => '2019-02-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => 'PC digunakan Shofia', 'assets' => [['asset_id' => 981, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2019-02-0016',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1280, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1048, 'condition' => 'Rusak', 'location_id' => 77]]],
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
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1498, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0003',
                'user_npk' => '023091',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2090, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0004',
                'user_npk' => '032029',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1571, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0005',
                'user_npk' => '033151',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1513, 'condition' => 'Rusak', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0006',
                'user_npk' => '053507',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2059, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0007',
                'user_npk' => '063675',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1508, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0008',
                'user_npk' => '063680',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2084, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0009',
                'user_npk' => '063706',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1569, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2020-05-0010',
                'user_npk' => '073833',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1522, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0011',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1548, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1550, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0012',
                'user_npk' => '094062',
                'admin_npk' => '053573',
                'req_type' => 'st',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1499, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0013',
                'user_npk' => '104133',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2053, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0014',
                'user_npk' => '110007',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 1052, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0015',
                'user_npk' => '110014',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1564, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0016',
                'user_npk' => '114175',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2087, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0017',
                'user_npk' => '114190',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1539, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0018',
                'user_npk' => '114195',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1503, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0019',
                'user_npk' => '114229',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1505, 'condition' => 'Rusak', 'location_id' => 77]]],
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1566, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0020',
                'user_npk' => '124272',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1530, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0021',
                'user_npk' => '124278',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 987, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0022',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1031, 'condition' => 'Rusak', 'location_id' => 77]]],
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1562, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0023',
                'user_npk' => '124316',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1030, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-05-0024',
                'user_npk' => '130096',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1526, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-05-0025',
                'user_npk' => '184679',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2096, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2020-05-0026',
                'user_npk' => '303617',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1525, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4937, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => 'Workstation dibawa ke rumah', 'assets' => [['asset_id' => 2080, 'condition' => 'Bagus', 'location_id' => 77]]],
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
                    ['type_id' => 55, 'model_id' => 352, 'reasoning' => null, 'assets' => [['asset_id' => 5851, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 94, 'model_id' => 177, 'reasoning' => null, 'assets' => [['asset_id' => 2099, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 94, 'model_id' => 178, 'reasoning' => null, 'assets' => [['asset_id' => 2100, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 86, 'model_id' => 233, 'reasoning' => null, 'assets' => [['asset_id' => 2628, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => 'asset RECON', 'assets' => [['asset_id' => 1700, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => 'Asset RECON', 'assets' => [['asset_id' => 1701, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 144, 'reasoning' => null, 'assets' => [['asset_id' => 1702, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0005',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1690, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 52, 'model_id' => 169, 'reasoning' => null, 'assets' => [['asset_id' => 2047, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 55, 'model_id' => 352, 'reasoning' => null, 'assets' => [['asset_id' => 5877, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5878, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5879, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5880, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5881, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5882, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5883, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5884, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5885, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5886, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5893, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5894, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5895, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5896, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5897, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5898, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5899, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 5900, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 57, 'model_id' => 449, 'reasoning' => null, 'assets' => [['asset_id' => 6204, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 57, 'model_id' => 456, 'reasoning' => null, 'assets' => [['asset_id' => 6205, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6206, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6207, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6208, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6209, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 64, 'model_id' => 475, 'reasoning' => null, 'assets' => [['asset_id' => 6245, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 67, 'model_id' => 500, 'reasoning' => null, 'assets' => [['asset_id' => 6280, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0006',
                'user_npk' => '114190',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1681, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2020-09-0007',
                'user_npk' => '194795',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1679, 'condition' => 'Rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-09-0008',
                'user_npk' => '020036',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-25 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4141, 'condition' => 'Bagus', 'location_id' => 197]]],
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
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3375, 'condition' => 'Bagus', 'location_id' => 236]]],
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
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3376, 'condition' => 'Bagus', 'location_id' => 236]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3373, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3378, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 3106, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 3105, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3377, 'condition' => 'Bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0008',
                'user_npk' => '023215',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4539, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0009',
                'user_npk' => '023224',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3944, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0010',
                'user_npk' => '073833',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4526, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0011',
                'user_npk' => '073865',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4529, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0012',
                'user_npk' => '083913',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4527, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0013',
                'user_npk' => '083914',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 292, 'reasoning' => null, 'assets' => [['asset_id' => 4541, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0014',
                'user_npk' => '083943',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4525, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0015',
                'user_npk' => '094062',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3942, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0016',
                'user_npk' => '094081',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4535, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0017',
                'user_npk' => '104136',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4493, 'condition' => 'Bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0018',
                'user_npk' => '124274',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4532, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0019',
                'user_npk' => '124281',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3969, 'condition' => 'Bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2020-10-0020',
                'user_npk' => '124310',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4531, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0021',
                'user_npk' => '194723',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4500, 'condition' => 'Bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0022',
                'user_npk' => '194867',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3861, 'condition' => 'Bagus', 'location_id' => 222]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4506, 'condition' => 'Bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0023',
                'user_npk' => '225148',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2704, 'condition' => 'Bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2020-10-0024',
                'user_npk' => '245423',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2670, 'condition' => 'Bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2020-10-0025',
                'user_npk' => '302616',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4645, 'condition' => 'Bagus', 'location_id' => 236]]],
                ],
            ],
            [
                'request_number' => '2020-10-0026',
                'user_npk' => '308618',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 292, 'reasoning' => null, 'assets' => [['asset_id' => 4540, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2020-10-0027',
                'user_npk' => '134362',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2082, 'condition' => 'Bagus', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-10-0028',
                'user_npk' => '134391',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 100, 'reasoning' => null, 'assets' => [['asset_id' => 1152, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-10-0029',
                'user_npk' => '194711',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 991, 'condition' => 'Rusak', 'location_id' => 77]]],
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
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 2056, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2020-11-0002',
                'user_npk' => '194820',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2020-11-09 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 1370, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2020-11-0003',
                'user_npk' => '104136',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1277, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2020-11-0004',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1546, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2021-02-0001',
                'user_npk' => '043585',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1717, 'condition' => 'Bagus', 'location_id' => 228]]],
                ],
            ],
            [
                'request_number' => '2021-02-0002',
                'user_npk' => '134370',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'untuk user di site',
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'untuk user di site', 'assets' => [['asset_id' => 1708, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1709, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1710, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2021-02-0003',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'user di site',
                'start_date' => '2021-02-09 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'user di site', 'assets' => [['asset_id' => 1721, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1722, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1724, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1725, 'condition' => 'Bagus', 'location_id' => 175]]],
                    ['type_id' => 51, 'model_id' => 147, 'reasoning' => null, 'assets' => [['asset_id' => 1726, 'condition' => 'Bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2021-02-0004',
                'user_npk' => '023058',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1488, 'condition' => 'Rusak', 'location_id' => 77]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1733, 'condition' => 'Bagus', 'location_id' => 228]]],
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
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1734, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => 'Dipakai Melki Freeport', 'assets' => [['asset_id' => 1806, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1805, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1436, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0002',
                'user_npk' => '194711',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1801, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2022-08-0003',
                'user_npk' => '305517',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1799, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2022-08-0004',
                'user_npk' => '022005',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-24 00:00:00',
                'items' => [
                    ['type_id' => 70, 'model_id' => 512, 'reasoning' => null, 'assets' => [['asset_id' => 6294, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0005',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-24 00:00:00',
                'items' => [
                    ['type_id' => 63, 'model_id' => 470, 'reasoning' => null, 'assets' => [['asset_id' => 6238, 'condition' => 'Bagus', 'location_id' => 151]]],
                ],
            ],
            [
                'request_number' => '2022-08-0006',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-25 00:00:00',
                'items' => [
                    ['type_id' => 62, 'model_id' => 424, 'reasoning' => null, 'assets' => [['asset_id' => 6120, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6121, 'condition' => 'Bagus', 'location_id' => 114], ['asset_id' => 6122, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2022-08-0007',
                'user_npk' => '020036',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1779, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2022-08-0008',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 57, 'model_id' => 450, 'reasoning' => null, 'assets' => [['asset_id' => 6210, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0009',
                'user_npk' => '073746',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1795, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0010',
                'user_npk' => '114200',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1777, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0011',
                'user_npk' => '124281',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1796, 'condition' => 'Bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2022-08-0012',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Dipakai Diki Freeport',
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 129, 'reasoning' => 'Dipakai Diki Freeport', 'assets' => [['asset_id' => 1778, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0013',
                'user_npk' => '144472',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1781, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0014',
                'user_npk' => '194723',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1785, 'condition' => 'Bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2022-08-0015',
                'user_npk' => '194848',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1793, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0016',
                'user_npk' => '204996',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1794, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2022-08-0017',
                'user_npk' => '063614',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1740, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2022-08-0018',
                'user_npk' => '094081',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1748, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2022-08-0019',
                'user_npk' => '104153',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1763, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0020',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Aldi Freeport Project; untuk Hery Firmanysah Freeport Project',
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 129, 'reasoning' => 'Untuk Aldi Freeport Project', 'assets' => [['asset_id' => 1745, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'untuk Hery Firmanysah Freeport Project', 'assets' => [['asset_id' => 1749, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2022-08-0021',
                'user_npk' => '184708',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1738, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2022-08-0022',
                'user_npk' => '194829',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1767, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2022-08-0023',
                'user_npk' => '205002',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1755, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1650, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1348, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'Dipakai Ase', 'assets' => [['asset_id' => 1815, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1820, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1821, 'condition' => 'Bagus', 'location_id' => 229]]],
                ],
            ],
            [
                'request_number' => '2022-11-0001',
                'user_npk' => '063679',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1356, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1825, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1823, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1828, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1834, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1812, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1789, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-01-0003',
                'user_npk' => '073775',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1430, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0004',
                'user_npk' => '083913',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2023-01-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 1405, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0005',
                'user_npk' => '033345',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 1833, 'condition' => 'Bagus', 'location_id' => 136]]],
                ],
            ],
            [
                'request_number' => '2023-01-0006',
                'user_npk' => '083914',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1673, 'condition' => 'Rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0007',
                'user_npk' => '124281',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 63, 'model_id' => 467, 'reasoning' => null, 'assets' => [['asset_id' => 6232, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2023-01-0008',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1824, 'condition' => 'Bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2023-01-0009',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1826, 'condition' => 'Bagus', 'location_id' => 221]]],
                    ['type_id' => 62, 'model_id' => 429, 'reasoning' => null, 'assets' => [['asset_id' => 6124, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0010',
                'user_npk' => '130072',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1267, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0011',
                'user_npk' => '164600',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1786, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0012',
                'user_npk' => '194891',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1424, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0013',
                'user_npk' => '225152',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1693, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0014',
                'user_npk' => '300217',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1422, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2023-01-0015',
                'user_npk' => '308818',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1760, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0016',
                'user_npk' => '313518',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1583, 'condition' => 'Rusak', 'location_id' => 138], ['asset_id' => 1609, 'condition' => 'Bagus', 'location_id' => 114]]],
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1818, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0017',
                'user_npk' => '124295',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'untuk user MPS PHR Zona 4 di site',
                'start_date' => '2023-01-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => 'untuk user MPS PHR Zona 4 di site', 'assets' => [['asset_id' => 1835, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1836, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1837, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-01-0018',
                'user_npk' => '225148',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1811, 'condition' => 'Bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2023-01-0019',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Iqbal Freeport; Bayu Iman Freeport',
                'start_date' => '2023-01-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'Iqbal Freeport', 'assets' => [['asset_id' => 1838, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'Bayu Iman Freeport', 'assets' => [['asset_id' => 1839, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1524, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1784, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1516, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1261, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0001',
                'user_npk' => '225164',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-13 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1390, 'condition' => 'Bagus', 'location_id' => 151]]],
                ],
            ],
            [
                'request_number' => '2023-06-0002',
                'user_npk' => '022020',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 486, 'reasoning' => null, 'assets' => [['asset_id' => 6259, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0003',
                'user_npk' => '114229',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 485, 'reasoning' => null, 'assets' => [['asset_id' => 6258, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0004',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'MPS PHR; dipakai di site MPS PHR Zona',
                'start_date' => '2023-06-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1843, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1846, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1847, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1850, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 60, 'model_id' => 408, 'reasoning' => 'dipakai di site MPS PHR Zona', 'assets' => [['asset_id' => 6088, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0005',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'MPS PHR',
                'start_date' => '2023-06-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1856, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1857, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1858, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1859, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1860, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1868, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-06-0006',
                'user_npk' => '194795',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1865, 'condition' => 'Bagus', 'location_id' => 153]]],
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
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1874, 'condition' => 'Bagus', 'location_id' => 226]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'MPS PHR', 'assets' => [['asset_id' => 1872, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => 'User Freeport', 'assets' => [['asset_id' => 1869, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1873, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 1870, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1875, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1876, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1615, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1878, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1437, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => null, 'assets' => [['asset_id' => 1879, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1439, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0006',
                'user_npk' => '235327',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1689, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2023-10-0007',
                'user_npk' => '235342',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1768, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2023-10-0008',
                'user_npk' => '225130',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-06 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1299, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0009',
                'user_npk' => '073833',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1403, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0010',
                'user_npk' => '104094',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1339, 'condition' => 'Bagus', 'location_id' => 232]]],
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1882, 'condition' => 'Bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2023-10-0011',
                'user_npk' => '235253',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1416, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0012',
                'user_npk' => '235273',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1881, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2023-10-0013',
                'user_npk' => '235322',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166]]],
                ],
            ],
            [
                'request_number' => '2023-10-0014',
                'user_npk' => '124330',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1284, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0015',
                'user_npk' => '134382',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1420, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2023-10-0016',
                'user_npk' => '235273',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1304, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2023-10-0017',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Freeport',
                'start_date' => '2023-10-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => 'Untuk Freeport', 'assets' => [['asset_id' => 1677, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0018',
                'user_npk' => '124295',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Zona 4',
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Untuk Zona 4', 'assets' => [['asset_id' => 1887, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0019',
                'user_npk' => '134390',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1886, 'condition' => 'Bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2023-10-0020',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 65, 'model_id' => 482, 'reasoning' => null, 'assets' => [['asset_id' => 6254, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2023-10-0021',
                'user_npk' => '300317',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1884, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2023-10-0022',
                'user_npk' => '308618',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1559, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2023-10-0023',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Untuk Freeport',
                'start_date' => '2023-10-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => 'Untuk Freeport', 'assets' => [['asset_id' => 1613, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1706, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1894, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Untuk Zona 4', 'assets' => [['asset_id' => 1888, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1890, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1891, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Security Graha 1 RE', 'assets' => [['asset_id' => 1305, 'condition' => 'Bagus', 'location_id' => 95]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1338, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 105, 'model_id' => 381, 'reasoning' => null, 'assets' => [['asset_id' => 5940, 'condition' => 'Bagus', 'location_id' => 174]]],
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
                    ['type_id' => 69, 'model_id' => 485, 'reasoning' => null, 'assets' => [['asset_id' => 6261, 'condition' => 'Bagus', 'location_id' => 154]]],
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
                    ['type_id' => 86, 'model_id' => 238, 'reasoning' => null, 'assets' => [['asset_id' => 2631, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => null, 'assets' => [['asset_id' => 5911, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1901, 'condition' => 'Bagus', 'location_id' => 165]]],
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
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1898, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1900, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1293, 'condition' => 'Bagus', 'location_id' => 104]]],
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
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1258, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1302, 'condition' => 'Bagus', 'location_id' => 165]]],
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
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1711, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1842, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1661, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'dm', 'assets' => [['asset_id' => 1746, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 51, 'model_id' => 147, 'reasoning' => null, 'assets' => [['asset_id' => 1719, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1406, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'pc process', 'assets' => [['asset_id' => 1297, 'condition' => 'Bagus', 'location_id' => 176]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1376, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1288, 'condition' => 'Bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2024-01-0016',
                'user_npk' => '154576',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1687, 'condition' => 'Bagus', 'location_id' => 222]]],
                ],
            ],
            [
                'request_number' => '2024-01-0017',
                'user_npk' => '194869',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1787, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-01-0018',
                'user_npk' => '215075',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1391, 'condition' => 'Bagus', 'location_id' => 176]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1775, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-01-0019',
                'user_npk' => '225160',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1379, 'condition' => 'Bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-01-0020',
                'user_npk' => '225168',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1830, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-01-0021',
                'user_npk' => '303617',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1674, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-01-0022',
                'user_npk' => '033340',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 86, 'model_id' => 233, 'reasoning' => null, 'assets' => [['asset_id' => 2629, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0023',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 69, 'model_id' => 484, 'reasoning' => null, 'assets' => [['asset_id' => 6256, 'condition' => 'Rusak', 'location_id' => 114], ['asset_id' => 6257, 'condition' => 'Rusak', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-01-0024',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 55, 'model_id' => 372, 'reasoning' => null, 'assets' => [['asset_id' => 5901, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5902, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5903, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5904, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5905, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5906, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5907, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5908, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5909, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 5910, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-01-0025',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1442, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 60, 'model_id' => 409, 'reasoning' => null, 'assets' => [['asset_id' => 6089, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 65, 'model_id' => 482, 'reasoning' => null, 'assets' => [['asset_id' => 6253, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 69, 'model_id' => 487, 'reasoning' => null, 'assets' => [['asset_id' => 6260, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1577, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 69, 'model_id' => 488, 'reasoning' => null, 'assets' => [['asset_id' => 6263, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 69, 'model_id' => 488, 'reasoning' => null, 'assets' => [['asset_id' => 6262, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 62, 'model_id' => 425, 'reasoning' => null, 'assets' => [['asset_id' => 6125, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 52, 'model_id' => 172, 'reasoning' => null, 'assets' => [['asset_id' => 2048, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 62, 'model_id' => 426, 'reasoning' => null, 'assets' => [['asset_id' => 6126, 'condition' => 'Bagus', 'location_id' => 165]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1903, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1902, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0001',
                'user_npk' => '022005',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1906, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2024-03-0002',
                'user_npk' => '032227',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1907, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2024-03-0003',
                'user_npk' => '033340',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 57, 'model_id' => 454, 'reasoning' => null, 'assets' => [['asset_id' => 6211, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 57, 'model_id' => 461, 'reasoning' => null, 'assets' => [['asset_id' => 6212, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-03-0004',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1576, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0005',
                'user_npk' => '063679',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1289, 'condition' => 'Bagus', 'location_id' => 120]]],
                ],
            ],
            [
                'request_number' => '2024-03-0006',
                'user_npk' => '094062',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1423, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0007',
                'user_npk' => '094077',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1392, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-03-0008',
                'user_npk' => '114191',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2095, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-03-0009',
                'user_npk' => '114195',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC Software Compress',
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => 'PC Software Compress', 'assets' => [['asset_id' => 1254, 'condition' => 'Bagus', 'location_id' => 140]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1283, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0010',
                'user_npk' => '124303',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1385, 'condition' => 'Bagus', 'location_id' => 176]]],
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1904, 'condition' => 'Bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2024-03-0011',
                'user_npk' => '124339',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2070, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0012',
                'user_npk' => '140134',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1349, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-03-0013',
                'user_npk' => '194855',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1911, 'condition' => 'Bagus', 'location_id' => 230]]],
                ],
            ],
            [
                'request_number' => '2024-03-0014',
                'user_npk' => '204983',
                'admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1607, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-03-0015',
                'user_npk' => '215050',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1321, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-03-0016',
                'user_npk' => '225145',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1357, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-03-0017',
                'user_npk' => '235287',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1342, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0018',
                'user_npk' => '235309',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2093, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-03-0019',
                'user_npk' => '235350',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1311, 'condition' => 'Bagus', 'location_id' => 231], ['asset_id' => 1345, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-03-0020',
                'user_npk' => '235358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1541, 'condition' => 'Bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-03-0021',
                'user_npk' => '315118',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1322, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-03-0022',
                'user_npk' => '245368',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1699, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-03-0023',
                'user_npk' => '110014',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1912, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-03-0024',
                'user_npk' => '114219',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1913, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-03-0025',
                'user_npk' => '235335',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1732, 'condition' => 'Bagus', 'location_id' => 140]]],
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
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1916, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1783, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1312, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC TRAINING', 'assets' => [['asset_id' => 1365, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0005',
                'user_npk' => '245370',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-04 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1730, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0006',
                'user_npk' => '194867',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-06 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1715, 'condition' => 'Bagus', 'location_id' => 175]]],
                ],
            ],
            [
                'request_number' => '2024-04-0007',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1435, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0008',
                'user_npk' => '104133',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1358, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0009',
                'user_npk' => '130072',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1303, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0010',
                'user_npk' => '134358',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2068, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0011',
                'user_npk' => '134413',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2086, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0012',
                'user_npk' => '194767',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1411, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0013',
                'user_npk' => '194768',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1337, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0014',
                'user_npk' => '194891',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1431, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0015',
                'user_npk' => '235281',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1756, 'condition' => 'Bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2024-04-0016',
                'user_npk' => '235324',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2079, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0017',
                'user_npk' => '235331',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1883, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0018',
                'user_npk' => '245369',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1644, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0019',
                'user_npk' => '315818',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-16 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2085, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0020',
                'user_npk' => '144495',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1635, 'condition' => 'Bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-04-0021',
                'user_npk' => '184705',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1686, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-04-0022',
                'user_npk' => '205016',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1712, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0023',
                'user_npk' => '215070',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1792, 'condition' => 'Bagus', 'location_id' => 225]]],
                ],
            ],
            [
                'request_number' => '2024-04-0024',
                'user_npk' => '235296',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1769, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-04-0025',
                'user_npk' => '300217',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2064, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0026',
                'user_npk' => '130090',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1866, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0027',
                'user_npk' => '245374',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1540, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-04-0028',
                'user_npk' => '033043',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1419, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0029',
                'user_npk' => '033232',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'WFA Rumah Indra',
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'WFA Rumah Indra', 'assets' => [['asset_id' => 1307, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-04-0030',
                'user_npk' => '124274',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1315, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-04-0031',
                'user_npk' => '194821',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1410, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-04-0032',
                'user_npk' => '225164',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1343, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0033',
                'user_npk' => '306117',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1417, 'condition' => 'Bagus', 'location_id' => 165]]],
                ],
            ],
            [
                'request_number' => '2024-04-0034',
                'user_npk' => '184668',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1737, 'condition' => 'Bagus', 'location_id' => 140]]],
                ],
            ],
            [
                'request_number' => '2024-04-0035',
                'user_npk' => '194829',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-25 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2067, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-04-0036',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1773, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1594, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1651, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-05-0003',
                'user_npk' => '235280',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1703, 'condition' => 'Bagus', 'location_id' => 224]]],
                ],
            ],
            [
                'request_number' => '2024-05-0004',
                'user_npk' => '235315',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 153, 'reasoning' => null, 'assets' => [['asset_id' => 1766, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-05-0005',
                'user_npk' => '245367',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1914, 'condition' => 'Bagus', 'location_id' => 139]]],
                ],
            ],
            [
                'request_number' => '2024-05-0006',
                'user_npk' => '205009',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-21 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2075, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-05-0007',
                'user_npk' => '235318',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1388, 'condition' => 'Bagus', 'location_id' => 120]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1428, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1797, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 51, 'model_id' => 142, 'reasoning' => null, 'assets' => [['asset_id' => 1664, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2024-06-0004',
                'user_npk' => '033043',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1714, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-06-0005',
                'user_npk' => '245390',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1753, 'condition' => 'Bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2024-07-0001',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-07-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1917, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1896, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1727, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1919, 'condition' => 'Bagus', 'location_id' => 222]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1743, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1729, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1735, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1694, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6266, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 6267, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6264, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1934, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1938, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1935, 'condition' => 'Bagus', 'location_id' => 229]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1933, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 69, 'model_id' => 489, 'reasoning' => null, 'assets' => [['asset_id' => 6265, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-10-0001',
                'user_npk' => '194742',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-14 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1399, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-10-0002',
                'user_npk' => '245382',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1776, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-10-0003',
                'user_npk' => '314018',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-10-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1889, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 69, 'model_id' => 490, 'reasoning' => null, 'assets' => [['asset_id' => 6268, 'condition' => 'Bagus', 'location_id' => 165]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1940, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1628, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1945, 'condition' => 'Bagus', 'location_id' => 165]]],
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
                    ['type_id' => 69, 'model_id' => 491, 'reasoning' => null, 'assets' => [['asset_id' => 6269, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1444, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1944, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1942, 'condition' => 'Bagus', 'location_id' => 231]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1943, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1404, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1671, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1568, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1880, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0011',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1408, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-12-0012',
                'user_npk' => '205005',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 1813, 'condition' => 'Bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2024-12-0013',
                'user_npk' => '245409',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-12 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1533, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0014',
                'user_npk' => '245385',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-13 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1592, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2024-12-0015',
                'user_npk' => '245417',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-17 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1400, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2024-12-0016',
                'user_npk' => '023013',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1551, 'condition' => 'Bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2024-12-0017',
                'user_npk' => '073775',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1294, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2024-12-0018',
                'user_npk' => '073865',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1290, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-12-0019',
                'user_npk' => '104153',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1971, 'condition' => 'Bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2024-12-0020',
                'user_npk' => '114236',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1946, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2024-12-0021',
                'user_npk' => '134367',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1301, 'condition' => 'Bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2024-12-0022',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Ginanjar; al Mukafa',
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Ginanjar', 'assets' => [['asset_id' => 1969, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'al Mukafa', 'assets' => [['asset_id' => 1970, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2024-12-0023',
                'user_npk' => '215071',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1675, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2024-12-0024',
                'user_npk' => '300917',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1336, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2024-12-0025',
                'user_npk' => '235364',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-31 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1974, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1807, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1972, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1973, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1975, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1977, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1980, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1692, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1306, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1443, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1978, 'condition' => 'Bagus', 'location_id' => 176]]],
                ],
            ],
            [
                'request_number' => '2025-01-0011',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1981, 'condition' => 'Bagus', 'location_id' => 137]]],
                ],
            ],
            [
                'request_number' => '2025-01-0012',
                'user_npk' => '255488',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1355, 'condition' => 'Bagus', 'location_id' => 114]]],
                ],
            ],
            [
                'request_number' => '2025-01-0013',
                'user_npk' => '104099',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1509, 'condition' => 'Rusak', 'location_id' => 77]]],
                ],
            ],
            [
                'request_number' => '2025-01-0014',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-24 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2025-01-0015',
                'user_npk' => '104099',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-24 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 1982, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-01-0016',
                'user_npk' => '245438',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1829, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-01-0017',
                'user_npk' => '255486',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1324, 'condition' => 'Bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2025-01-0018',
                'user_npk' => '255489',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-30 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1367, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC HYSYS', 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1751, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 62, 'model_id' => 427, 'reasoning' => null, 'assets' => [['asset_id' => 6129, 'condition' => 'Bagus', 'location_id' => 153]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1991, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1723, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1742, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1350, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Jogja RE 2', 'assets' => [['asset_id' => 1286, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1414, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Di Jogja RE 2', 'assets' => [['asset_id' => 1329, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1397, 'condition' => 'Bagus', 'location_id' => 215], ['asset_id' => 1401, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Digunakan Personil PKL', 'assets' => [['asset_id' => 1371, 'condition' => 'Bagus', 'location_id' => 222]]],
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
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1750, 'condition' => 'Bagus', 'location_id' => 120]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'Di Rumah', 'assets' => [['asset_id' => 1386, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0012',
                'user_npk' => '255491',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1678, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2025-02-0013',
                'user_npk' => '235253',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-19 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1814, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1928, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1680, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0016',
                'user_npk' => '235322',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1926, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-02-0017',
                'user_npk' => '073833',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1561, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-02-0018',
                'user_npk' => '194767',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1623, 'condition' => 'Bagus', 'location_id' => 121]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1758, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-02-0019',
                'user_npk' => '063680',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1573, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-02-0020',
                'user_npk' => '114200',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1772, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1929, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1313, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1570, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 162, 'reasoning' => null, 'assets' => [['asset_id' => 1993, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1893, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1995, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1994, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1378, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1764, 'condition' => 'Bagus', 'location_id' => 140]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 2000, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1512, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1931, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2934, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2941, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0005',
                'user_npk' => '134413',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2933, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0006',
                'user_npk' => '184678',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2931, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0007',
                'user_npk' => '194820',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2936, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0008',
                'user_npk' => '194891',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2935, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-05-0009',
                'user_npk' => '204983',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-05-19 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2923, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2929, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2918, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2773, 'condition' => 'Bagus', 'location_id' => 243]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2932, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2939, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2943, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2940, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2802, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2794, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1621, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2775, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3411, 'condition' => 'Bagus', 'location_id' => 224]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2928, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2703, 'condition' => 'Bagus', 'location_id' => 222]]],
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
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3618, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2782, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2701, 'condition' => 'Bagus', 'location_id' => 222]]],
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
                    ['type_id' => 1, 'model_id' => 247, 'reasoning' => null, 'assets' => [['asset_id' => 3410, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2925, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3617, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 1, 'model_id' => 253, 'reasoning' => null, 'assets' => [['asset_id' => 3616, 'condition' => 'Bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2025-06-0001',
                'user_npk' => '073866',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2797, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0002',
                'user_npk' => '114236',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2823, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0003',
                'user_npk' => '130096',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2825, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0004',
                'user_npk' => '134370',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2804, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0005',
                'user_npk' => '184708',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2816, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0006',
                'user_npk' => '194757',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 242, 'reasoning' => null, 'assets' => [['asset_id' => 2828, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0007',
                'user_npk' => '194825',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2820, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0008',
                'user_npk' => '235348',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2818, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0009',
                'user_npk' => '235354',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2815, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0010',
                'user_npk' => '235355',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2819, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0011',
                'user_npk' => '235363',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2793, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0012',
                'user_npk' => '245438',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2826, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0013',
                'user_npk' => '308818',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4404, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0014',
                'user_npk' => '314018',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-04 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2824, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-06-0015',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'Di PHR JP',
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'Di PHR JP', 'assets' => [['asset_id' => 2006, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-06-0016',
                'user_npk' => '194778',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3418, 'condition' => 'Bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-06-0017',
                'user_npk' => '205002',
                'admin_npk' => '140133',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-16 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3429, 'condition' => 'Bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-06-0018',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PHR JP',
                'start_date' => '2025-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 2007, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-06-0019',
                'user_npk' => '184697',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-06-25 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1992, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1663, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1716, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1871, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 5917, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1802, 'condition' => 'Bagus', 'location_id' => 230]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1273, 'condition' => 'Bagus', 'location_id' => 139], ['asset_id' => 1433, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1445, 'condition' => 'Bagus', 'location_id' => 120]]],
                    ['type_id' => 55, 'model_id' => 367, 'reasoning' => null, 'assets' => [['asset_id' => 5918, 'condition' => 'Bagus', 'location_id' => 120], ['asset_id' => 5919, 'condition' => 'Bagus', 'location_id' => 120]]],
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
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1565, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 164, 'reasoning' => null, 'assets' => [['asset_id' => 2008, 'condition' => 'Bagus', 'location_id' => 153]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1885, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1788, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1446, 'condition' => 'Bagus', 'location_id' => 232]]],
                    ['type_id' => 55, 'model_id' => 367, 'reasoning' => null, 'assets' => [['asset_id' => 5920, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 163, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2004, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 1754, 'condition' => 'Bagus', 'location_id' => 215]]],
                    ['type_id' => 55, 'model_id' => 374, 'reasoning' => 'PHR JP', 'assets' => [['asset_id' => 5916, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1927, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1761, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => null, 'assets' => [['asset_id' => 1932, 'condition' => 'Bagus', 'location_id' => 230]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1810, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1939, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1782, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1537, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1996, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1682, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1655, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1354, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0006',
                'user_npk' => '235303',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1922, 'condition' => 'Bagus', 'location_id' => 164]]],
                ],
            ],
            [
                'request_number' => '2025-10-0007',
                'user_npk' => '245402',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1634, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0008',
                'user_npk' => '255481',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1567, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0009',
                'user_npk' => '255500FI',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'FREEPORT',
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2010, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0010',
                'user_npk' => '255569',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1757, 'condition' => 'Bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2025-10-0011',
                'user_npk' => '255573FI',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'FREEPORT',
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 154, 'reasoning' => 'FREEPORT', 'assets' => [['asset_id' => 2009, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2025-10-0012',
                'user_npk' => '255580',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-20 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1897, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2025-10-0013',
                'user_npk' => '255571',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1362, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2025-10-0014',
                'user_npk' => '255581',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-21 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1320, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2025-10-0015',
                'user_npk' => '225168',
                'admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-10-31 00:00:00',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4119, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1966, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1448, 'condition' => 'Bagus', 'location_id' => 121]]],
                    ['type_id' => 55, 'model_id' => 373, 'reasoning' => null, 'assets' => [['asset_id' => 5923, 'condition' => 'Bagus', 'location_id' => 121], ['asset_id' => 5924, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1447, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1808, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1557, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1620, 'condition' => 'Bagus', 'location_id' => 222]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2785, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4648, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2774, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3882, 'condition' => 'Bagus', 'location_id' => 223], ['asset_id' => 4041, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 4956, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 4953, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4994, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2784, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 4950, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3949, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1923, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4998, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 4952, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4999, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2803, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3985, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5003, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2811, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 2, 'model_id' => 302, 'reasoning' => null, 'assets' => [['asset_id' => 4955, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 4010, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4576, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1999, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 5001, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4654, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 148, 'reasoning' => null, 'assets' => [['asset_id' => 1997, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2652, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2651, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3873, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4647, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1937, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 2786, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1949, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3464, 'condition' => 'Bagus', 'location_id' => 137]]],
                    ['type_id' => 4, 'model_id' => 279, 'reasoning' => null, 'assets' => [['asset_id' => 4343, 'condition' => 'Bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 289, 'reasoning' => null, 'assets' => [['asset_id' => 4989, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3462, 'condition' => 'Bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 297, 'reasoning' => null, 'assets' => [['asset_id' => 4997, 'condition' => 'Bagus', 'location_id' => 246]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3455, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3453, 'condition' => 'Bagus', 'location_id' => 137]]],
                    ['type_id' => 2, 'model_id' => 297, 'reasoning' => null, 'assets' => [['asset_id' => 4995, 'condition' => 'Bagus', 'location_id' => 174]]],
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
                    ['type_id' => 1, 'model_id' => 241, 'reasoning' => null, 'assets' => [['asset_id' => 3463, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 155, 'reasoning' => null, 'assets' => [['asset_id' => 2012, 'condition' => 'Bagus', 'location_id' => 155]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1646, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1959, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1684, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1948, 'condition' => 'Bagus', 'location_id' => 120]]],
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
                    ['type_id' => 51, 'model_id' => 146, 'reasoning' => null, 'assets' => [['asset_id' => 2013, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1988, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-02-0009',
                'user_npk' => '245438',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-23 00:00:00',
                'items' => [
                    ['type_id' => 60, 'model_id' => 410, 'reasoning' => null, 'assets' => [['asset_id' => 6090, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-02-0010',
                'user_npk' => '255522',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 2003, 'condition' => 'Bagus', 'location_id' => 221]]],
                ],
            ],
            [
                'request_number' => '2026-02-0011',
                'user_npk' => '255480',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-26 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1862, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1990, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1864, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1848, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1849, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1877, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1851, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1853, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1986, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3628, 'condition' => 'Bagus', 'location_id' => 121]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1844, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1625, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1852, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1861, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => 'Asset Di Freeport', 'assets' => [['asset_id' => 1580, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1752, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1425, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0010',
                'user_npk' => '255486',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1854, 'condition' => 'Bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0011',
                'user_npk' => '255488',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1547, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1855, 'condition' => 'Bagus', 'location_id' => 245], ['asset_id' => 1985, 'condition' => 'Bagus', 'location_id' => 245]]],
                ],
            ],
            [
                'request_number' => '2026-04-0012',
                'user_npk' => '265603',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1418, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0013',
                'user_npk' => '265609',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1369, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0014',
                'user_npk' => '265611',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2094, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0015',
                'user_npk' => '265612',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1331, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-04-0016',
                'user_npk' => '265623',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1279, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0017',
                'user_npk' => '265625',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1353, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0018',
                'user_npk' => '265626',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-28 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1327, 'condition' => 'Bagus', 'location_id' => 232]]],
                ],
            ],
            [
                'request_number' => '2026-04-0019',
                'user_npk' => '255495',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-04-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1840, 'condition' => 'Bagus', 'location_id' => 243]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1908, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1845, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 51, 'model_id' => 159, 'reasoning' => null, 'assets' => [['asset_id' => 1892, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2014, 'condition' => 'Bagus', 'location_id' => 137]]],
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
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1791, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 165, 'reasoning' => null, 'assets' => [['asset_id' => 2016, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1683, 'condition' => 'Bagus', 'location_id' => 221]]],
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1867, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1575, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1759, 'condition' => 'Bagus', 'location_id' => 140]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1924, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1899, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2017, 'condition' => 'Bagus', 'location_id' => 138]]],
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
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1798, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2019, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1731, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2018, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 2015, 'condition' => 'Bagus', 'location_id' => 115]]],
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
                    ['type_id' => 51, 'model_id' => 163, 'reasoning' => null, 'assets' => [['asset_id' => 2005, 'condition' => 'Bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-05-0016',
                'user_npk' => '134391',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1920, 'condition' => 'Bagus', 'location_id' => 139]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1688, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1930, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1549, 'condition' => 'Bagus', 'location_id' => 115]]],
                ],
            ],
            [
                'request_number' => '2026-07-0005',
                'user_npk' => '020036',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-15 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3649, 'condition' => 'Bagus', 'location_id' => 138]]],
                ],
            ],
            [
                'request_number' => '2026-07-0006',
                'user_npk' => '245385',
                'admin_npk' => '255578',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-15 00:00:00',
                'items' => [
                    ['type_id' => 1, 'model_id' => 251, 'reasoning' => null, 'assets' => [['asset_id' => 3640, 'condition' => 'Bagus', 'location_id' => 121], ['asset_id' => 3641, 'condition' => 'Bagus', 'location_id' => 121]]],
                ],
            ],
            [
                'request_number' => '2026-07-0007',
                'user_npk' => '265656',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-07-27 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1335, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2025, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1341, 'condition' => 'Bagus', 'location_id' => 223]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1698, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1936, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1375, 'condition' => 'Bagus', 'location_id' => 242]]],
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
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => 'Lokasi FREEPORT', 'assets' => [['asset_id' => 2026, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1956, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1636, 'condition' => 'Bagus', 'location_id' => 230]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1771, 'condition' => 'Bagus', 'location_id' => 175]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1800, 'condition' => 'Bagus', 'location_id' => 215]]],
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
                    ['type_id' => 51, 'model_id' => 149, 'reasoning' => null, 'assets' => [['asset_id' => 2028, 'condition' => 'Bagus', 'location_id' => 245]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'MAGANG PIPING', 'assets' => [['asset_id' => 1427, 'condition' => 'Bagus', 'location_id' => 114]]],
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
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1519, 'condition' => 'Bagus', 'location_id' => 223]]],
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1643, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 51, 'model_id' => 140, 'reasoning' => null, 'assets' => [['asset_id' => 2027, 'condition' => 'Bagus', 'location_id' => 136]]],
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
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1449, 'condition' => 'Bagus', 'location_id' => 121]]],
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2063, 'condition' => 'Rusak', 'location_id' => 77]]],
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
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1921, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1653, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1976, 'condition' => 'Bagus', 'location_id' => 176]]],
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
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1441, 'condition' => 'Bagus', 'location_id' => 229]]],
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
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1770, 'condition' => 'Bagus', 'location_id' => 225]]],
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1790, 'condition' => 'Bagus', 'location_id' => 225]]],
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
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2030, 'condition' => 'Bagus', 'location_id' => 153]]],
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
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1368, 'condition' => 'Bagus', 'location_id' => 221]]],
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
                    ['type_id' => 50, 'model_id' => 103, 'reasoning' => null, 'assets' => [['asset_id' => 1440, 'condition' => 'Bagus', 'location_id' => 154]]],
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
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1744, 'condition' => 'Bagus', 'location_id' => 117]]],
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2029, 'condition' => 'Bagus', 'location_id' => 117]]],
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
                    ['type_id' => 51, 'model_id' => 161, 'reasoning' => null, 'assets' => [['asset_id' => 1925, 'condition' => 'Bagus', 'location_id' => 223]]],
                ],
            ],
            [
                'request_number' => '2026-09-0013',
                'user_npk' => '245394',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-14 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1950, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-09-0014',
                'user_npk' => '235278',
                'admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1863, 'condition' => 'Bagus', 'location_id' => 215]]],
                ],
            ],
            [
                'request_number' => '2026-09-0015',
                'user_npk' => '265640',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-18 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 165, 'reasoning' => null, 'assets' => [['asset_id' => 2032, 'condition' => 'Bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2026-09-0016',
                'user_npk' => '265664',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-21 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 2031, 'condition' => 'Bagus', 'location_id' => 242]]],
                ],
            ],
            [
                'request_number' => '2026-09-0017',
                'user_npk' => '265639',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-23 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2033, 'condition' => 'Bagus', 'location_id' => 231]]],
                ],
            ],
            [
                'request_number' => '2026-09-0018',
                'user_npk' => '245409',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-28 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1822, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-09-0019',
                'user_npk' => '235355',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 2011, 'condition' => 'Bagus', 'location_id' => 117]]],
                ],
            ],
            [
                'request_number' => '2026-09-0020',
                'user_npk' => '255598',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-29 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 131, 'reasoning' => null, 'assets' => [['asset_id' => 1633, 'condition' => 'Bagus', 'location_id' => 153]]],
                ],
            ],
            [
                'request_number' => '2026-10-0007',
                'user_npk' => '124274',
                'admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-10-02 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 132, 'reasoning' => null, 'assets' => [['asset_id' => 1553, 'condition' => 'Bagus', 'location_id' => 232]]],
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
                $newAssetStatus = $isSt ? 'Dipinjam (ST)' : 'Di-assign (LT)';
                $lifecycleActionType = $isSt ? 'Peminjaman' : 'Assignment';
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
                            'previous_state' => json_encode(['status' => 'Tersedia'], JSON_UNESCAPED_UNICODE),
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
