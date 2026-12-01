<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ActualHistoricalRequestSeeder extends Seeder
{
    /**
     * Run the migrated historical (already returned) Assignment (LT) and Borrowing (ST) request seeds from AMS.
     * Total requests: 188 (357 historical fulfillments)
     */
    public function run(): void
    {
        $records = [
            [
                'request_number' => '2018-03-0001',
                'user_npk' => '022001',
                'admin_npk' => '053573',
                'return_admin_npk' => '302716',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-03-27 00:00:00',
                'return_date' => '2018-03-27 13:53:58',
                'items' => [
                    ['type_id' => 52, 'model_id' => 171, 'reasoning' => null, 'assets' => [['asset_id' => 2045, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2018-03-27 00:00:00', 'return_at' => '2018-03-27 13:53:58']]],
                ],
            ],
            [
                'request_number' => '2018-04-0001',
                'user_npk' => '020036',
                'admin_npk' => '225164',
                'return_admin_npk' => '302716',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2018-04-16 00:00:00',
                'return_date' => '2018-04-16 15:18:49',
                'items' => [
                    ['type_id' => 51, 'model_id' => 121, 'reasoning' => null, 'assets' => [['asset_id' => 1511, 'condition' => 'Bagus', 'location_id' => 230, 'assigned_at' => '2018-04-16 00:00:00', 'return_at' => '2018-04-16 15:18:49']]],
                ],
            ],
            [
                'request_number' => '2019-02-0017',
                'user_npk' => '033232',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:20:35',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1261, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:20:35']]],
                ],
            ],
            [
                'request_number' => '2019-02-0018',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Process All',
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 15:09:27',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => 'Process All', 'assets' => [['asset_id' => 1176, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 15:09:27']]],
                ],
            ],
            [
                'request_number' => '2019-02-0019',
                'user_npk' => '104160',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:03:30',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1189, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:03:30']]],
                ],
            ],
            [
                'request_number' => '2019-02-0020',
                'user_npk' => '124274',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 09:56:24',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1313, 'condition' => 'Bagus', 'location_id' => 225, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 09:56:24']]],
                ],
            ],
            [
                'request_number' => '2019-02-0021',
                'user_npk' => '124303',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:55:26',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:55:26']]],
                ],
            ],
            [
                'request_number' => '2019-02-0022',
                'user_npk' => '134382',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 11:10:54',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1254, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 11:10:54']]],
                ],
            ],
            [
                'request_number' => '2019-02-0023',
                'user_npk' => '134417',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:10:48',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2066, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:10:48']]],
                ],
            ],
            [
                'request_number' => '2019-02-0024',
                'user_npk' => '164610',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:26:13',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1179, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:26:13']]],
                ],
            ],
            [
                'request_number' => '2019-02-0025',
                'user_npk' => '164610',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 14:26:17',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1179, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 14:26:17']]],
                ],
            ],
            [
                'request_number' => '2019-02-0026',
                'user_npk' => '184655',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 09:50:37',
                'items' => [
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1190, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 09:50:37']]],
                ],
            ],
            [
                'request_number' => '2019-02-0027',
                'user_npk' => '184656',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 12:58:34',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 12:58:34']]],
                ],
            ],
            [
                'request_number' => '2019-02-0028',
                'user_npk' => '184669',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 15:05:18',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 15:05:18']]],
                ],
            ],
            [
                'request_number' => '2019-02-0029',
                'user_npk' => '184672',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 10:03:42',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1234, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 10:03:42']]],
                ],
            ],
            [
                'request_number' => '2019-02-0030',
                'user_npk' => '184689',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 13:26:09',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1320, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 13:26:09']]],
                ],
            ],
            [
                'request_number' => '2019-02-0031',
                'user_npk' => '300917',
                'admin_npk' => '306117',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 11:12:54',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 11:12:54']]],
                ],
            ],
            [
                'request_number' => '2019-02-0032',
                'user_npk' => '300917',
                'admin_npk' => '306117',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 11:13:13',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 11:13:13']]],
                ],
            ],
            [
                'request_number' => '2019-02-0033',
                'user_npk' => '300917',
                'admin_npk' => '306117',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 11:13:59',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 11:13:59']]],
                ],
            ],
            [
                'request_number' => '2019-02-0034',
                'user_npk' => '308818',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 13:02:38',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 997, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 13:02:38']]],
                ],
            ],
            [
                'request_number' => '2019-02-0035',
                'user_npk' => '313418',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 13:28:19',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1286, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 13:28:19']]],
                ],
            ],
            [
                'request_number' => '2019-02-0036',
                'user_npk' => '314518',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 13:39:03',
                'items' => [
                    ['type_id' => 50, 'model_id' => 101, 'reasoning' => null, 'assets' => [['asset_id' => 1042, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 13:39:03']]],
                ],
            ],
            [
                'request_number' => '2019-02-0037',
                'user_npk' => '315218',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-18 13:19:35',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 959, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-18 13:19:35']]],
                ],
            ],
            [
                'request_number' => '2019-02-0038',
                'user_npk' => '120052',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-22 09:19:45',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1299, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-22 09:19:45']]],
                ],
            ],
            [
                'request_number' => '2019-02-0039',
                'user_npk' => '300917',
                'admin_npk' => '306117',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2019-02-22 10:23:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2019-02-22 10:23:00']]],
                ],
            ],
            [
                'request_number' => '2019-02-0040',
                'user_npk' => '104142',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2023-01-12 15:21:55',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1268, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2023-01-12 15:21:55']]],
                ],
            ],
            [
                'request_number' => '2019-02-0041',
                'user_npk' => '316318',
                'admin_npk' => '306117',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2023-01-13 09:57:58',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1300, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2023-01-13 09:57:58']]],
                ],
            ],
            [
                'request_number' => '2019-02-0042',
                'user_npk' => '120037',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2023-10-28 23:10:17',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1262, 'condition' => 'Bagus', 'location_id' => 175, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2023-10-28 23:10:17']]],
                ],
            ],
            [
                'request_number' => '2019-02-0043',
                'user_npk' => '304217',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2023-10-28 22:45:42',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1311, 'condition' => 'Bagus', 'location_id' => 231, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2023-10-28 22:45:42']]],
                ],
            ],
            [
                'request_number' => '2019-02-0044',
                'user_npk' => '184649',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2023-11-06 15:29:11',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1304, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2023-11-06 15:29:11']]],
                ],
            ],
            [
                'request_number' => '2019-02-0045',
                'user_npk' => '308418',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2025-01-13 08:26:21',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1557, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2025-01-13 08:26:21']]],
                ],
            ],
            [
                'request_number' => '2019-02-0046',
                'user_npk' => '124303',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-18 00:00:00',
                'return_date' => '2025-02-07 21:23:32',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2019-02-18 00:00:00', 'return_at' => '2025-02-07 21:23:32']]],
                ],
            ],
            [
                'request_number' => '2019-02-0047',
                'user_npk' => '300917',
                'admin_npk' => '306117',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-22 00:00:00',
                'return_date' => '2019-02-22 10:23:22',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1281, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2019-02-22 00:00:00', 'return_at' => '2019-02-22 10:23:22']]],
                ],
            ],
            [
                'request_number' => '2019-02-0048',
                'user_npk' => '184657',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-22 00:00:00',
                'return_date' => '2023-10-28 22:57:33',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1299, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2019-02-22 00:00:00', 'return_at' => '2023-10-28 22:57:33']]],
                ],
            ],
            [
                'request_number' => '2019-02-0049',
                'user_npk' => '130076',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-02-22 00:00:00',
                'return_date' => '2025-10-20 19:31:04',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1320, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2019-02-22 00:00:00', 'return_at' => '2025-10-20 19:31:04']]],
                ],
            ],
            [
                'request_number' => '2019-05-0001',
                'user_npk' => '130089',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2019-05-13 00:00:00',
                'return_date' => '2023-01-13 10:01:39',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1603, 'condition' => 'Hilang', 'location_id' => 223, 'assigned_at' => '2019-05-13 00:00:00', 'return_at' => '2023-01-13 10:01:39']]],
                ],
            ],
            [
                'request_number' => '2020-05-0027',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 978, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 989, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 990, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 991, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 992, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 996, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1000, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1001, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1054, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 980, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1174, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1184, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1209, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1220, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1234, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1245, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1251, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 101, 'reasoning' => null, 'assets' => [['asset_id' => 1044, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 105, 'reasoning' => null, 'assets' => [['asset_id' => 1096, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 99, 'reasoning' => null, 'assets' => [['asset_id' => 1128, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 100, 'reasoning' => null, 'assets' => [['asset_id' => 1142, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1146, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1151, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1153, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1154, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 110, 'reasoning' => null, 'assets' => [['asset_id' => 1158, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1178, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1179, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1180, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1191, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1198, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1254, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1255, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1258, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1263, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1265, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1266, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1269, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1282, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1289, 'condition' => 'Bagus', 'location_id' => 120, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1294, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1296, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1301, 'condition' => 'Bagus', 'location_id' => 245, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1305, 'condition' => 'Bagus', 'location_id' => 95, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1307, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1308, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1310, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1315, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1319, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1323, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1329, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1331, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1335, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1337, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1338, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1345, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1352, 'condition' => 'Rusak', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1353, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1358, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1372, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1373, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1375, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1376, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1379, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1382, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1385, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1389, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1390, 'condition' => 'Bagus', 'location_id' => 151, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1392, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1394, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1396, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1399, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1401, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1402, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1403, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1404, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1405, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1408, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1411, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1412, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1413, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1414, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1416, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1417, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1421, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1422, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1424, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1426, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1427, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1434, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 120, 'reasoning' => null, 'assets' => [['asset_id' => 1462, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1528, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1541, 'condition' => 'Bagus', 'location_id' => 225, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1543, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1609, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1610, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1611, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1627, 'condition' => 'Rusak', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1650, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1651, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1573, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1574, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1575, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1576, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1589, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1592, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1593, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1594, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1595, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1596, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1634, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1635, 'condition' => 'Bagus', 'location_id' => 225, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1636, 'condition' => 'Bagus', 'location_id' => 230, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1590, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1591, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1597, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1598, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1599, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1600, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1601, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1602, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1603, 'condition' => 'Hilang', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1604, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1607, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1608, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1612, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1613, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1615, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1616, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1617, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1619, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1620, 'condition' => 'Bagus', 'location_id' => 222, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1621, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1622, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1624, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1628, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1629, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1630, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1631, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1643, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1644, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1645, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1646, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1655, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1657, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1665, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1690, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1691, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1693, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1661, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2065, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2067, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2072, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2073, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2074, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2075, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2077, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2078, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2091, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2092, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2095, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2088, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 2089, 'condition' => 'Bagus', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                ],
            ],
            [
                'request_number' => '2020-05-0028',
                'user_npk' => '053573',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'st',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2020-05-22 00:00:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 128, 'reasoning' => null, 'assets' => [['asset_id' => 1495, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1496, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00'], ['asset_id' => 1497, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-05-22 00:00:00']]],
                ],
            ],
            [
                'request_number' => '2020-05-0029',
                'user_npk' => '184699',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2020-11-09 15:16:48',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1313, 'condition' => 'Bagus', 'location_id' => 225, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-11-09 15:16:48']]],
                ],
            ],
            [
                'request_number' => '2020-05-0030',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2020-11-23 10:48:45',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1546, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2020-11-23 10:48:45']]],
                ],
            ],
            [
                'request_number' => '2020-05-0031',
                'user_npk' => '204944',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-10 17:18:12',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1696, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-10 17:18:12']]],
                ],
            ],
            [
                'request_number' => '2020-05-0032',
                'user_npk' => '304017',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-10 17:14:30',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1563, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-10 17:14:30']]],
                ],
            ],
            [
                'request_number' => '2020-05-0033',
                'user_npk' => '104156',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-12 10:17:30',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1279, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-12 10:17:30']]],
                ],
            ],
            [
                'request_number' => '2020-05-0034',
                'user_npk' => '144502',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-12 10:03:36',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 969, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-12 10:03:36']]],
                ],
            ],
            [
                'request_number' => '2020-05-0035',
                'user_npk' => '312318',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-12 13:25:48',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1271, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-12 13:25:48']]],
                ],
            ],
            [
                'request_number' => '2020-05-0036',
                'user_npk' => '023096',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-13 15:00:31',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1203, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-13 15:00:31']]],
                ],
            ],
            [
                'request_number' => '2020-05-0037',
                'user_npk' => '104094',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-13 15:02:35',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1316, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-13 15:02:35']]],
                ],
            ],
            [
                'request_number' => '2020-05-0038',
                'user_npk' => '164601',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-13 14:08:19',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1244, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-13 14:08:19']]],
                ],
            ],
            [
                'request_number' => '2020-05-0039',
                'user_npk' => '184655',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-13 13:40:24',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1286, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-13 13:40:24']]],
                ],
            ],
            [
                'request_number' => '2020-05-0040',
                'user_npk' => '194862',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-13 15:01:24',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1391, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-13 15:01:24']]],
                ],
            ],
            [
                'request_number' => '2020-05-0041',
                'user_npk' => '033268',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-01-20 10:52:20',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1246, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-01-20 10:52:20']]],
                ],
            ],
            [
                'request_number' => '2020-05-0042',
                'user_npk' => '194771',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-10-27 22:04:37',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1347, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-10-27 22:04:37']]],
                ],
            ],
            [
                'request_number' => '2020-05-0043',
                'user_npk' => '301817',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-10-27 22:13:18',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1425, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-10-27 22:13:18']]],
                ],
            ],
            [
                'request_number' => '2020-05-0044',
                'user_npk' => '184659',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-10-28 23:07:54',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1284, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-10-28 23:07:54']]],
                ],
            ],
            [
                'request_number' => '2020-05-0045',
                'user_npk' => '194922',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-10-28 23:03:50',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1420, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-10-28 23:03:50']]],
                ],
            ],
            [
                'request_number' => '2020-05-0046',
                'user_npk' => '304217',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2023-10-28 22:45:47',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1311, 'condition' => 'Bagus', 'location_id' => 231, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2023-10-28 22:45:47']]],
                ],
            ],
            [
                'request_number' => '2020-05-0047',
                'user_npk' => '033019',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2025-01-24 09:42:35',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1280, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2025-01-24 09:42:35']]],
                ],
            ],
            [
                'request_number' => '2020-05-0048',
                'user_npk' => '073833',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2025-02-15 23:37:44',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1290, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2025-02-15 23:37:44']]],
                ],
            ],
            [
                'request_number' => '2020-05-0049',
                'user_npk' => '194738',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2025-02-16 04:11:50',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1336, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2025-02-16 04:11:50']]],
                ],
            ],
            [
                'request_number' => '2020-05-0050',
                'user_npk' => '194845',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2025-02-16 05:32:04',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1386, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2025-02-16 05:32:04']]],
                ],
            ],
            [
                'request_number' => '2020-05-0051',
                'user_npk' => '083933',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-05-22 00:00:00',
                'return_date' => '2025-02-21 10:05:26',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1561, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-05-22 00:00:00', 'return_at' => '2025-02-21 10:05:26']]],
                ],
            ],
            [
                'request_number' => '2020-06-0002',
                'user_npk' => '022020',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-06-16 00:00:00',
                'return_date' => '2021-02-09 05:51:21',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1703, 'condition' => 'Bagus', 'location_id' => 224, 'assigned_at' => '2020-06-16 00:00:00', 'return_at' => '2021-02-09 05:51:21']]],
                ],
            ],
            [
                'request_number' => '2020-09-0009',
                'user_npk' => '194795',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-09-24 00:00:00',
                'return_date' => '2020-09-24 15:48:02',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1678, 'condition' => 'Bagus', 'location_id' => 153, 'assigned_at' => '2020-09-24 00:00:00', 'return_at' => '2020-09-24 15:48:02']]],
                ],
            ],
            [
                'request_number' => '2020-10-0030',
                'user_npk' => '023058',
                'admin_npk' => '130090',
                'return_admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'return_date' => '2020-10-19 13:22:33',
                'items' => [
                    ['type_id' => 3, 'model_id' => 268, 'reasoning' => null, 'assets' => [['asset_id' => 3864, 'condition' => 'Bagus', 'location_id' => 175, 'assigned_at' => '2020-10-19 00:00:00', 'return_at' => '2020-10-19 13:22:33']]],
                ],
            ],
            [
                'request_number' => '2020-10-0031',
                'user_npk' => '124271',
                'admin_npk' => '130090',
                'return_admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'return_date' => '2020-10-19 09:44:38',
                'items' => [
                    ['type_id' => 2, 'model_id' => 295, 'reasoning' => null, 'assets' => [['asset_id' => 4606, 'condition' => 'Bagus', 'location_id' => 192, 'assigned_at' => '2020-10-19 00:00:00', 'return_at' => '2020-10-19 09:44:38']]],
                ],
            ],
            [
                'request_number' => '2020-10-0032',
                'user_npk' => '194759',
                'admin_npk' => '130090',
                'return_admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'return_date' => '2020-10-19 09:45:06',
                'items' => [
                    ['type_id' => 2, 'model_id' => 295, 'reasoning' => null, 'assets' => [['asset_id' => 4607, 'condition' => 'Bagus', 'location_id' => 192, 'assigned_at' => '2020-10-19 00:00:00', 'return_at' => '2020-10-19 09:45:06']]],
                ],
            ],
            [
                'request_number' => '2020-10-0033',
                'user_npk' => '304217',
                'admin_npk' => '130090',
                'return_admin_npk' => '130090',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-19 00:00:00',
                'return_date' => '2020-10-19 09:28:34',
                'items' => [
                    ['type_id' => 2, 'model_id' => 295, 'reasoning' => null, 'assets' => [['asset_id' => 4601, 'condition' => 'Bagus', 'location_id' => 192, 'assigned_at' => '2020-10-19 00:00:00', 'return_at' => '2020-10-19 09:28:34']]],
                ],
            ],
            [
                'request_number' => '2020-10-0034',
                'user_npk' => '194758',
                'admin_npk' => '225164',
                'return_admin_npk' => '316118',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2020-10-22 14:06:41',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1254, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2020-10-22 14:06:41']]],
                ],
            ],
            [
                'request_number' => '2020-10-0035',
                'user_npk' => '194922',
                'admin_npk' => '225164',
                'return_admin_npk' => '316118',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2020-10-22 14:08:49',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1420, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2020-10-22 14:08:49']]],
                ],
            ],
            [
                'request_number' => '2020-10-0036',
                'user_npk' => '194862',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2022-09-13 09:34:21',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1650, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2022-09-13 09:34:21']]],
                ],
            ],
            [
                'request_number' => '2020-10-0037',
                'user_npk' => '194782',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2022-10-27 11:07:17',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2022-10-27 11:07:17']]],
                ],
            ],
            [
                'request_number' => '2020-10-0038',
                'user_npk' => '144502',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-01-12 10:03:43',
                'items' => [
                    ['type_id' => 50, 'model_id' => 98, 'reasoning' => null, 'assets' => [['asset_id' => 969, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-01-12 10:03:43']]],
                ],
            ],
            [
                'request_number' => '2020-10-0039',
                'user_npk' => '023096',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-01-13 14:59:54',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1203, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-01-13 14:59:54']]],
                ],
            ],
            [
                'request_number' => '2020-10-0040',
                'user_npk' => '300516',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-01-13 14:59:06',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1203, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-01-13 14:59:06']]],
                ],
            ],
            [
                'request_number' => '2020-10-0041',
                'user_npk' => '300516',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-01-13 14:59:11',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1203, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-01-13 14:59:11']]],
                ],
            ],
            [
                'request_number' => '2020-10-0042',
                'user_npk' => '300516',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-01-13 14:59:38',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1203, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-01-13 14:59:38']]],
                ],
            ],
            [
                'request_number' => '2020-10-0043',
                'user_npk' => '304217',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2023-10-28 22:45:50',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1311, 'condition' => 'Bagus', 'location_id' => 231, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2023-10-28 22:45:50']]],
                ],
            ],
            [
                'request_number' => '2020-10-0044',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2025-01-24 09:42:42',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1280, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2025-01-24 09:42:42']]],
                ],
            ],
            [
                'request_number' => '2020-10-0045',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-22 00:00:00',
                'return_date' => '2025-01-24 09:42:45',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1280, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-10-22 00:00:00', 'return_at' => '2025-01-24 09:42:45']]],
                ],
            ],
            [
                'request_number' => '2020-10-0046',
                'user_npk' => '204932',
                'admin_npk' => '225164',
                'return_admin_npk' => '316118',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-10-26 00:00:00',
                'return_date' => '2020-10-26 10:53:54',
                'items' => [
                    ['type_id' => 53, 'model_id' => 174, 'reasoning' => null, 'assets' => [['asset_id' => 2085, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2020-10-26 00:00:00', 'return_at' => '2020-10-26 10:53:54']]],
                ],
            ],
            [
                'request_number' => '2020-11-0005',
                'user_npk' => '184670',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-09 00:00:00',
                'return_date' => '2020-11-09 15:25:08',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1294, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2020-11-09 00:00:00', 'return_at' => '2020-11-09 15:25:08']]],
                ],
            ],
            [
                'request_number' => '2020-11-0006',
                'user_npk' => '194871',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-09 00:00:00',
                'return_date' => '2023-01-12 16:47:39',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1301, 'condition' => 'Bagus', 'location_id' => 245, 'assigned_at' => '2020-11-09 00:00:00', 'return_at' => '2023-01-12 16:47:39']]],
                ],
            ],
            [
                'request_number' => '2020-11-0007',
                'user_npk' => '194741',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'RTO 1 Lantai 2',
                'start_date' => '2020-11-09 00:00:00',
                'return_date' => '2025-02-15 22:39:44',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'RTO 1 Lantai 2', 'assets' => [['asset_id' => 1329, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2020-11-09 00:00:00', 'return_at' => '2025-02-15 22:39:44']]],
                ],
            ],
            [
                'request_number' => '2020-11-0008',
                'user_npk' => '063614',
                'admin_npk' => '053573',
                'return_admin_npk' => '316118',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-10 00:00:00',
                'return_date' => '2020-11-10 11:03:49',
                'items' => [
                    ['type_id' => 50, 'model_id' => 90, 'reasoning' => null, 'assets' => [['asset_id' => 773, 'condition' => 'Rusak', 'location_id' => 77, 'assigned_at' => '2020-11-10 00:00:00', 'return_at' => '2020-11-10 11:03:49']]],
                ],
            ],
            [
                'request_number' => '2020-11-0009',
                'user_npk' => '194709',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-10 00:00:00',
                'return_date' => '2022-11-08 09:00:51',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1332, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2020-11-10 00:00:00', 'return_at' => '2022-11-08 09:00:51']]],
                ],
            ],
            [
                'request_number' => '2020-11-0010',
                'user_npk' => '194772',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-10 00:00:00',
                'return_date' => '2023-01-12 10:16:50',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1346, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-11-10 00:00:00', 'return_at' => '2023-01-12 10:16:50']]],
                ],
            ],
            [
                'request_number' => '2020-11-0011',
                'user_npk' => '315218',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-10 00:00:00',
                'return_date' => '2023-10-27 22:45:48',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1403, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2020-11-10 00:00:00', 'return_at' => '2023-10-27 22:45:48']]],
                ],
            ],
            [
                'request_number' => '2020-11-0012',
                'user_npk' => '194798',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-10 00:00:00',
                'return_date' => '2025-01-21 09:25:54',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1355, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-11-10 00:00:00', 'return_at' => '2025-01-21 09:25:54']]],
                ],
            ],
            [
                'request_number' => '2020-11-0013',
                'user_npk' => '306817',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2020-11-16 00:00:00',
                'return_date' => '2023-01-12 15:21:43',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1268, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2020-11-16 00:00:00', 'return_at' => '2023-01-12 15:21:43']]],
                ],
            ],
            [
                'request_number' => '2021-02-0005',
                'user_npk' => '134370',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-09 00:00:00',
                'return_date' => '2021-02-09 06:39:40',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1708, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2021-02-09 00:00:00', 'return_at' => '2021-02-09 06:39:40']]],
                ],
            ],
            [
                'request_number' => '2021-02-0006',
                'user_npk' => '205014',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'Dipakai di rumah',
                'start_date' => '2021-02-09 00:00:00',
                'return_date' => '2021-02-09 06:49:43',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'Dipakai di rumah', 'assets' => [['asset_id' => 1712, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2021-02-09 00:00:00', 'return_at' => '2021-02-09 06:49:43']]],
                ],
            ],
            [
                'request_number' => '2021-02-0007',
                'user_npk' => '194816',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2021-02-22 00:00:00',
                'return_date' => '2021-02-22 14:52:20',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1656, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2021-02-22 00:00:00', 'return_at' => '2021-02-22 14:52:20']]],
                ],
            ],
            [
                'request_number' => '2022-08-0024',
                'user_npk' => '124293',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'return_date' => '2022-08-04 15:40:00',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1804, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2022-08-04 00:00:00', 'return_at' => '2022-08-04 15:40:00']]],
                ],
            ],
            [
                'request_number' => '2022-08-0025',
                'user_npk' => '124293',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-04 00:00:00',
                'return_date' => '2026-05-25 13:29:12',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1804, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2022-08-04 00:00:00', 'return_at' => '2026-05-25 13:29:12']]],
                ],
            ],
            [
                'request_number' => '2022-08-0026',
                'user_npk' => '053598',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'return_date' => '2022-08-29 15:23:28',
                'items' => [
                    ['type_id' => 57, 'model_id' => 449, 'reasoning' => null, 'assets' => [['asset_id' => 6203, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2022-08-29 00:00:00', 'return_at' => '2022-08-29 15:23:28']]],
                ],
            ],
            [
                'request_number' => '2022-08-0027',
                'user_npk' => '194778',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'return_date' => '2022-08-29 15:01:28',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1754, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2022-08-29 00:00:00', 'return_at' => '2022-08-29 15:01:28']]],
                ],
            ],
            [
                'request_number' => '2022-08-0028',
                'user_npk' => '205002',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'return_date' => '2022-08-29 14:43:38',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1755, 'condition' => 'Bagus', 'location_id' => 115, 'assigned_at' => '2022-08-29 00:00:00', 'return_at' => '2022-08-29 14:43:38']]],
                ],
            ],
            [
                'request_number' => '2022-08-0029',
                'user_npk' => '205002',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-08-29 00:00:00',
                'return_date' => '2022-08-29 15:01:53',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1755, 'condition' => 'Bagus', 'location_id' => 115, 'assigned_at' => '2022-08-29 00:00:00', 'return_at' => '2022-08-29 15:01:53']]],
                ],
            ],
            [
                'request_number' => '2022-09-0002',
                'user_npk' => '225147',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-09-14 00:00:00',
                'return_date' => '2023-01-13 11:43:37',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1727, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2022-09-14 00:00:00', 'return_at' => '2023-01-13 11:43:37']]],
                ],
            ],
            [
                'request_number' => '2022-09-0003',
                'user_npk' => '225153',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-09-14 00:00:00',
                'return_date' => '2023-01-13 11:47:24',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1797, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2022-09-14 00:00:00', 'return_at' => '2023-01-13 11:47:24']]],
                ],
            ],
            [
                'request_number' => '2022-09-0004',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-09-14 00:00:00',
                'return_date' => '2026-10-02 11:00:19',
                'items' => [
                    ['type_id' => 51, 'model_id' => 132, 'reasoning' => null, 'assets' => [['asset_id' => 1553, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2022-09-14 00:00:00', 'return_at' => '2026-10-02 11:00:19']]],
                ],
            ],
            [
                'request_number' => '2022-09-0005',
                'user_npk' => '154565',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-09-15 00:00:00',
                'return_date' => '2023-01-13 09:54:11',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1623, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2022-09-15 00:00:00', 'return_at' => '2023-01-13 09:54:11']]],
                ],
            ],
            [
                'request_number' => '2022-10-0005',
                'user_npk' => '184670',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-10-31 00:00:00',
                'return_date' => '2024-04-16 13:39:25',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1303, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2022-10-31 00:00:00', 'return_at' => '2024-04-16 13:39:25']]],
                ],
            ],
            [
                'request_number' => '2022-11-0002',
                'user_npk' => '215075',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-02 00:00:00',
                'return_date' => '2023-01-13 14:20:43',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1775, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2022-11-02 00:00:00', 'return_at' => '2023-01-13 14:20:43']]],
                ],
            ],
            [
                'request_number' => '2022-11-0003',
                'user_npk' => '184691',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-08 00:00:00',
                'return_date' => '2022-11-08 08:56:35',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1399, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2022-11-08 00:00:00', 'return_at' => '2022-11-08 08:56:35']]],
                ],
            ],
            [
                'request_number' => '2022-11-0004',
                'user_npk' => '315318',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-08 00:00:00',
                'return_date' => '2023-01-13 14:42:47',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1332, 'condition' => 'Bagus', 'location_id' => 166, 'assigned_at' => '2022-11-08 00:00:00', 'return_at' => '2023-01-13 14:42:47']]],
                ],
            ],
            [
                'request_number' => '2022-11-0005',
                'user_npk' => '204992',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-18 00:00:00',
                'return_date' => '2022-11-18 11:28:58',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1267, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2022-11-18 00:00:00', 'return_at' => '2022-11-18 11:28:58']]],
                ],
            ],
            [
                'request_number' => '2022-11-0006',
                'user_npk' => '205014',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-18 00:00:00',
                'return_date' => '2022-11-18 11:21:40',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1712, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2022-11-18 00:00:00', 'return_at' => '2022-11-18 11:21:40']]],
                ],
            ],
            [
                'request_number' => '2022-11-0007',
                'user_npk' => '063680',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-21 00:00:00',
                'return_date' => '2022-11-21 16:12:38',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1680, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2022-11-21 00:00:00', 'return_at' => '2022-11-21 16:12:38']]],
                ],
            ],
            [
                'request_number' => '2022-11-0008',
                'user_npk' => '311518',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-21 00:00:00',
                'return_date' => '2022-11-21 13:54:07',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1577, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2022-11-21 00:00:00', 'return_at' => '2022-11-21 13:54:07']]],
                ],
            ],
            [
                'request_number' => '2022-11-0009',
                'user_npk' => '225168',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-21 00:00:00',
                'return_date' => '2022-12-09 13:32:35',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1656, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2022-11-21 00:00:00', 'return_at' => '2022-12-09 13:32:35']]],
                ],
            ],
            [
                'request_number' => '2022-11-0010',
                'user_npk' => '130072',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-21 00:00:00',
                'return_date' => '2023-01-13 13:31:21',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1267, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2022-11-21 00:00:00', 'return_at' => '2023-01-13 13:31:21']]],
                ],
            ],
            [
                'request_number' => '2022-11-0011',
                'user_npk' => '225156',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-21 00:00:00',
                'return_date' => '2023-01-13 13:44:47',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1671, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2022-11-21 00:00:00', 'return_at' => '2023-01-13 13:44:47']]],
                ],
            ],
            [
                'request_number' => '2022-11-0012',
                'user_npk' => '225161',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-22 00:00:00',
                'return_date' => '2023-01-13 11:39:07',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1542, 'condition' => 'Bagus', 'location_id' => 115, 'assigned_at' => '2022-11-22 00:00:00', 'return_at' => '2023-01-13 11:39:07']]],
                ],
            ],
            [
                'request_number' => '2022-11-0013',
                'user_npk' => '124328',
                'admin_npk' => '053573',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2022-11-29 00:00:00',
                'return_date' => '2023-01-13 15:41:33',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1544, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2022-11-29 00:00:00', 'return_at' => '2023-01-13 15:41:33']]],
                ],
            ],
            [
                'request_number' => '2023-01-0020',
                'user_npk' => '225147',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'return_date' => '2023-01-13 11:50:34',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1727, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2023-01-13 00:00:00', 'return_at' => '2023-01-13 11:50:34']]],
                ],
            ],
            [
                'request_number' => '2023-01-0021',
                'user_npk' => '225148',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'return_date' => '2023-01-16 10:40:49',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1808, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2023-01-13 00:00:00', 'return_at' => '2023-01-16 10:40:49']]],
                ],
            ],
            [
                'request_number' => '2023-01-0022',
                'user_npk' => '225159',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'return_date' => '2023-02-02 16:51:32',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1784, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2023-01-13 00:00:00', 'return_at' => '2023-02-02 16:51:32']]],
                ],
            ],
            [
                'request_number' => '2023-01-0023',
                'user_npk' => '184705',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'return_date' => '2024-04-17 14:47:51',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1686, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2023-01-13 00:00:00', 'return_at' => '2024-04-17 14:47:51']]],
                ],
            ],
            [
                'request_number' => '2023-01-0024',
                'user_npk' => '225129',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-13 00:00:00',
                'return_date' => '2025-07-21 08:51:16',
                'items' => [
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => null, 'assets' => [['asset_id' => 1788, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2023-01-13 00:00:00', 'return_at' => '2025-07-21 08:51:16']]],
                ],
            ],
            [
                'request_number' => '2023-01-0025',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-01-20 00:00:00',
                'return_date' => '2023-01-20 10:32:26',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1840, 'condition' => 'Bagus', 'location_id' => 243, 'assigned_at' => '2023-01-20 00:00:00', 'return_at' => '2023-01-20 10:32:26']]],
                ],
            ],
            [
                'request_number' => '2023-06-0007',
                'user_npk' => '124299',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-21 00:00:00',
                'return_date' => '2023-06-21 17:23:05',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1850, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2023-06-21 00:00:00', 'return_at' => '2023-06-21 15:39:59']]],
                    ['type_id' => 69, 'model_id' => 485, 'reasoning' => null, 'assets' => [['asset_id' => 6258, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2023-06-21 00:00:00', 'return_at' => '2023-06-21 17:23:05']]],
                ],
            ],
            [
                'request_number' => '2023-06-0008',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-23 00:00:00',
                'return_date' => '2023-06-23 14:32:03',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1854, 'condition' => 'Bagus', 'location_id' => 245, 'assigned_at' => '2023-06-23 00:00:00', 'return_at' => '2023-06-23 14:32:03']]],
                ],
            ],
            [
                'request_number' => '2023-06-0009',
                'user_npk' => '225174',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-06-23 00:00:00',
                'return_date' => '2023-06-23 15:23:22',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1866, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2023-06-23 00:00:00', 'return_at' => '2023-06-23 15:23:22']]],
                ],
            ],
            [
                'request_number' => '2023-09-0003',
                'user_npk' => '134408',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-09-08 00:00:00',
                'return_date' => '2023-09-08 11:08:09',
                'items' => [
                    ['type_id' => 69, 'model_id' => 487, 'reasoning' => null, 'assets' => [['asset_id' => 6260, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2023-09-08 00:00:00', 'return_at' => '2023-09-08 11:08:09']]],
                ],
            ],
            [
                'request_number' => '2023-10-0024',
                'user_npk' => '235293',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-02 00:00:00',
                'return_date' => '2024-04-16 13:58:18',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1542, 'condition' => 'Bagus', 'location_id' => 115, 'assigned_at' => '2023-10-02 00:00:00', 'return_at' => '2024-04-16 13:58:18']]],
                ],
            ],
            [
                'request_number' => '2023-10-0025',
                'user_npk' => '104103',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-04 00:00:00',
                'return_date' => '2023-10-04 17:57:11',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1437, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2023-10-04 00:00:00', 'return_at' => '2023-10-04 17:57:11']]],
                ],
            ],
            [
                'request_number' => '2023-10-0026',
                'user_npk' => '235331',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-06 00:00:00',
                'return_date' => '2023-10-06 09:07:05',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1644, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2023-10-06 00:00:00', 'return_at' => '2023-10-06 09:07:05']]],
                ],
            ],
            [
                'request_number' => '2023-10-0027',
                'user_npk' => '300317',
                'admin_npk' => '225164',
                'return_admin_npk' => '306117',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-10-27 00:00:00',
                'return_date' => '2023-10-27 17:06:26',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1613, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2023-10-27 00:00:00', 'return_at' => '2023-10-27 17:06:26']]],
                ],
            ],
            [
                'request_number' => '2023-11-0006',
                'user_npk' => '140133',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-11-06 00:00:00',
                'return_date' => '2024-04-25 11:29:07',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1400, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2023-11-06 00:00:00', 'return_at' => '2024-04-25 11:29:07']]],
                ],
            ],
            [
                'request_number' => '2023-11-0007',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2023-11-06 00:00:00',
                'return_date' => '2024-12-10 15:29:42',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1549, 'condition' => 'Bagus', 'location_id' => 115, 'assigned_at' => '2023-11-06 00:00:00', 'return_at' => '2024-12-10 15:29:42']]],
                ],
            ],
            [
                'request_number' => '2024-01-0026',
                'user_npk' => '023064',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 08:34:37',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => null, 'assets' => [['asset_id' => 1568, 'condition' => 'Bagus', 'location_id' => 138, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 08:34:37']]],
                ],
            ],
            [
                'request_number' => '2024-01-0027',
                'user_npk' => '023208',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 09:49:25',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1389, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 09:49:25']]],
                ],
            ],
            [
                'request_number' => '2024-01-0028',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 08:37:23',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1258, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 08:37:23']]],
                ],
            ],
            [
                'request_number' => '2024-01-0029',
                'user_npk' => '073770',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 08:37:29',
                'items' => [
                    ['type_id' => 50, 'model_id' => 107, 'reasoning' => null, 'assets' => [['asset_id' => 1258, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 08:37:29']]],
                ],
            ],
            [
                'request_number' => '2024-01-0030',
                'user_npk' => '114195',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'dm',
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 09:24:31',
                'items' => [
                    ['type_id' => 50, 'model_id' => 111, 'reasoning' => null, 'assets' => [['asset_id' => 1241, 'condition' => 'Rusak', 'location_id' => 139, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 08:26:10']]],
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'dm', 'assets' => [['asset_id' => 1367, 'condition' => 'Bagus', 'location_id' => 245, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 09:24:31']]],
                ],
            ],
            [
                'request_number' => '2024-01-0031',
                'user_npk' => '184679',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-22 00:00:00',
                'return_date' => '2024-03-12 09:46:15',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2096, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2024-01-22 00:00:00', 'return_at' => '2024-03-12 09:46:15']]],
                ],
            ],
            [
                'request_number' => '2024-01-0032',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 09:17:59',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1898, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 09:17:59']]],
                ],
            ],
            [
                'request_number' => '2024-01-0033',
                'user_npk' => '194809',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 09:25:13',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1417, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 09:25:13']]],
                ],
            ],
            [
                'request_number' => '2024-01-0034',
                'user_npk' => '225215Z4',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 10:01:01',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1336, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 10:01:01']]],
                ],
            ],
            [
                'request_number' => '2024-01-0035',
                'user_npk' => '235291',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 08:57:42',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 08:57:42']]],
                ],
            ],
            [
                'request_number' => '2024-01-0036',
                'user_npk' => '235291',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 08:57:51',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 08:57:51']]],
                ],
            ],
            [
                'request_number' => '2024-01-0037',
                'user_npk' => '308418',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-23 09:19:58',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1899, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-23 09:19:58']]],
                ],
            ],
            [
                'request_number' => '2024-01-0038',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-24 17:31:12',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1878, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-24 17:31:12']]],
                ],
            ],
            [
                'request_number' => '2024-01-0039',
                'user_npk' => '124310',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-24 16:54:50',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1901, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-24 16:54:50']]],
                ],
            ],
            [
                'request_number' => '2024-01-0040',
                'user_npk' => '308418',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-01-24 16:54:42',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1899, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-01-24 16:54:42']]],
                ],
            ],
            [
                'request_number' => '2024-01-0041',
                'user_npk' => '063614',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-03-12 09:59:34',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1740, 'condition' => 'Bagus', 'location_id' => 232, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-12 09:59:34']]],
                ],
            ],
            [
                'request_number' => '2024-01-0042',
                'user_npk' => '184706',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-03-12 09:53:49',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1654, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-12 09:53:49']]],
                ],
            ],
            [
                'request_number' => '2024-01-0043',
                'user_npk' => '225152',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-03-13 10:38:20',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1620, 'condition' => 'Bagus', 'location_id' => 222, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-13 10:38:20']]],
                ],
            ],
            [
                'request_number' => '2024-01-0044',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'DM',
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-03-25 11:28:30',
                'items' => [
                    ['type_id' => 51, 'model_id' => 130, 'reasoning' => 'DM', 'assets' => [['asset_id' => 1547, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-25 11:16:05']]],
                    ['type_id' => 51, 'model_id' => 152, 'reasoning' => 'DM', 'assets' => [['asset_id' => 1797, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-25 11:28:30']]],
                ],
            ],
            [
                'request_number' => '2024-01-0045',
                'user_npk' => '114191',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => 'DM',
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-03-26 15:04:48',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => 'DM', 'assets' => [['asset_id' => 1438, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-26 15:04:48'], ['asset_id' => 1439, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-03-26 15:04:01']]],
                ],
            ],
            [
                'request_number' => '2024-01-0046',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'DM',
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-04-01 09:13:56',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => 'DM', 'assets' => [['asset_id' => 1783, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-04-01 09:13:56']]],
                ],
            ],
            [
                'request_number' => '2024-01-0047',
                'user_npk' => '194809',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-04-24 08:56:08',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1417, 'condition' => 'Bagus', 'location_id' => 165, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-04-24 08:56:08']]],
                ],
            ],
            [
                'request_number' => '2024-01-0048',
                'user_npk' => '204983',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-05-08 08:34:25',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1764, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-05-08 08:34:25']]],
                ],
            ],
            [
                'request_number' => '2024-01-0049',
                'user_npk' => '225144',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2024-07-08 10:15:20',
                'items' => [
                    ['type_id' => 51, 'model_id' => 157, 'reasoning' => null, 'assets' => [['asset_id' => 1880, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2024-07-08 10:15:20']]],
                ],
            ],
            [
                'request_number' => '2024-01-0050',
                'user_npk' => '144511',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2025-02-13 08:50:05',
                'items' => [
                    ['type_id' => 51, 'model_id' => 143, 'reasoning' => null, 'assets' => [['asset_id' => 1742, 'condition' => 'Bagus', 'location_id' => 175, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2025-02-13 08:50:05']]],
                ],
            ],
            [
                'request_number' => '2024-01-0051',
                'user_npk' => '194711',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2025-02-16 04:46:05',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1801, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2025-02-16 04:46:05']]],
                ],
            ],
            [
                'request_number' => '2024-01-0052',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC TRAINING',
                'start_date' => '2024-01-23 00:00:00',
                'return_date' => '2025-03-26 14:50:42',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC TRAINING', 'assets' => [['asset_id' => 1378, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2024-01-23 00:00:00', 'return_at' => '2025-03-26 14:50:42']]],
                ],
            ],
            [
                'request_number' => '2024-03-0026',
                'user_npk' => '194797',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-12 00:00:00',
                'return_date' => '2025-01-15 10:49:11',
                'items' => [
                    ['type_id' => 53, 'model_id' => 173, 'reasoning' => null, 'assets' => [['asset_id' => 2094, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2024-03-12 00:00:00', 'return_at' => '2025-01-15 10:49:11']]],
                ],
            ],
            [
                'request_number' => '2024-03-0027',
                'user_npk' => '225152',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-03-13 00:00:00',
                'return_date' => '2024-11-13 13:33:29',
                'items' => [
                    ['type_id' => 51, 'model_id' => 138, 'reasoning' => null, 'assets' => [['asset_id' => 1620, 'condition' => 'Bagus', 'location_id' => 222, 'assigned_at' => '2024-03-13 00:00:00', 'return_at' => '2024-11-13 13:33:29']]],
                ],
            ],
            [
                'request_number' => '2024-04-0037',
                'user_npk' => '073752',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-04-17 00:00:00',
                'return_date' => '2024-04-25 11:12:32',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1278, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2024-04-17 00:00:00', 'return_at' => '2024-04-25 11:12:32']]],
                ],
            ],
            [
                'request_number' => '2024-05-0008',
                'user_npk' => '022005',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-05-08 00:00:00',
                'return_date' => '2025-02-14 14:37:40',
                'items' => [
                    ['type_id' => 51, 'model_id' => 118, 'reasoning' => null, 'assets' => [['asset_id' => 1680, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2024-05-08 00:00:00', 'return_at' => '2025-02-14 14:37:40']]],
                ],
            ],
            [
                'request_number' => '2024-05-0009',
                'user_npk' => '053573',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => 'PC TRAINING',
                'start_date' => '2024-05-31 00:00:00',
                'return_date' => '2024-06-03 08:12:28',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => 'PC TRAINING', 'assets' => [['asset_id' => 1418, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2024-05-31 00:00:00', 'return_at' => '2024-06-03 08:12:28']]],
                ],
            ],
            [
                'request_number' => '2024-06-0006',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-03 00:00:00',
                'return_date' => '2024-06-03 09:04:57',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1286, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2024-06-03 00:00:00', 'return_at' => '2024-06-03 09:04:57']]],
                ],
            ],
            [
                'request_number' => '2024-06-0007',
                'user_npk' => '124299',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-06-03 00:00:00',
                'return_date' => '2026-04-28 14:44:21',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1418, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2024-06-03 00:00:00', 'return_at' => '2026-04-28 14:44:21']]],
                ],
            ],
            [
                'request_number' => '2024-11-0004',
                'user_npk' => '114195',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-11-13 00:00:00',
                'return_date' => '2024-12-13 13:53:14',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1941, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2024-11-13 00:00:00', 'return_at' => '2024-12-13 13:53:14']]],
                ],
            ],
            [
                'request_number' => '2024-12-0026',
                'user_npk' => '184678',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-04 00:00:00',
                'return_date' => '2025-01-15 13:23:12',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1443, 'condition' => 'Bagus', 'location_id' => 139, 'assigned_at' => '2024-12-04 00:00:00', 'return_at' => '2025-01-15 13:23:12']]],
                ],
            ],
            [
                'request_number' => '2024-12-0027',
                'user_npk' => '073860',
                'admin_npk' => '053573',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'return_date' => '2024-12-11 08:09:04',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1408, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2024-12-11 00:00:00', 'return_at' => '2024-12-11 08:09:04']]],
                ],
            ],
            [
                'request_number' => '2024-12-0028',
                'user_npk' => '154565',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'return_date' => '2025-01-17 14:07:05',
                'items' => [
                    ['type_id' => 50, 'model_id' => 89, 'reasoning' => null, 'assets' => [['asset_id' => 1439, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2024-12-11 00:00:00', 'return_at' => '2025-01-17 14:07:05']]],
                ],
            ],
            [
                'request_number' => '2024-12-0029',
                'user_npk' => '063622',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-11 00:00:00',
                'return_date' => '2025-02-15 23:26:56',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1827, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2024-12-11 00:00:00', 'return_at' => '2025-02-15 23:26:56']]],
                ],
            ],
            [
                'request_number' => '2024-12-0030',
                'user_npk' => '110018',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-13 00:00:00',
                'return_date' => '2024-12-13 16:26:30',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1636, 'condition' => 'Bagus', 'location_id' => 230, 'assigned_at' => '2024-12-13 00:00:00', 'return_at' => '2024-12-13 16:26:30']]],
                ],
            ],
            [
                'request_number' => '2024-12-0031',
                'user_npk' => '245385',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-13 00:00:00',
                'return_date' => '2024-12-13 17:18:50',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1592, 'condition' => 'Bagus', 'location_id' => 114, 'assigned_at' => '2024-12-13 00:00:00', 'return_at' => '2024-12-13 17:18:50'], ['asset_id' => 1636, 'condition' => 'Bagus', 'location_id' => 230, 'assigned_at' => '2024-12-13 00:00:00', 'return_at' => '2024-12-13 16:26:34']]],
                ],
            ],
            [
                'request_number' => '2024-12-0032',
                'user_npk' => '114236',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-13 00:00:00',
                'return_date' => '2025-02-16 07:35:49',
                'items' => [
                    ['type_id' => 51, 'model_id' => 156, 'reasoning' => null, 'assets' => [['asset_id' => 1822, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2024-12-13 00:00:00', 'return_at' => '2025-02-16 07:35:49']]],
                ],
            ],
            [
                'request_number' => '2024-12-0033',
                'user_npk' => '073775',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'return_date' => '2024-12-27 11:24:40',
                'items' => [
                    ['type_id' => 51, 'model_id' => 150, 'reasoning' => null, 'assets' => [['asset_id' => 1750, 'condition' => 'Bagus', 'location_id' => 120, 'assigned_at' => '2024-12-27 00:00:00', 'return_at' => '2024-12-27 11:24:40']]],
                ],
            ],
            [
                'request_number' => '2024-12-0034',
                'user_npk' => '134408',
                'admin_npk' => '225164',
                'return_admin_npk' => '053573',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'return_date' => '2024-12-27 16:13:29',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1969, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2024-12-27 00:00:00', 'return_at' => '2024-12-27 16:13:29']]],
                ],
            ],
            [
                'request_number' => '2024-12-0035',
                'user_npk' => '110018',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'return_date' => '2025-02-15 22:48:23',
                'items' => [
                    ['type_id' => 51, 'model_id' => 137, 'reasoning' => null, 'assets' => [['asset_id' => 1636, 'condition' => 'Bagus', 'location_id' => 230, 'assigned_at' => '2024-12-27 00:00:00', 'return_at' => '2025-02-15 22:48:23']]],
                ],
            ],
            [
                'request_number' => '2024-12-0036',
                'user_npk' => '194711',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2024-12-27 00:00:00',
                'return_date' => '2025-02-16 04:46:19',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1801, 'condition' => 'Bagus', 'location_id' => 176, 'assigned_at' => '2024-12-27 00:00:00', 'return_at' => '2025-02-16 04:46:19']]],
                ],
            ],
            [
                'request_number' => '2025-01-0019',
                'user_npk' => '033019',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-01-24 00:00:00',
                'return_date' => '2025-01-24 11:19:37',
                'items' => [
                    ['type_id' => 50, 'model_id' => 97, 'reasoning' => null, 'assets' => [['asset_id' => 1429, 'condition' => 'Bagus', 'location_id' => 223, 'assigned_at' => '2025-01-24 00:00:00', 'return_at' => '2025-01-24 11:19:37']]],
                ],
            ],
            [
                'request_number' => '2025-02-0021',
                'user_npk' => '114236',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-16 00:00:00',
                'return_date' => '2026-05-04 14:34:39',
                'items' => [
                    ['type_id' => 51, 'model_id' => 136, 'reasoning' => null, 'assets' => [['asset_id' => 1560, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2025-02-16 00:00:00', 'return_at' => '2026-05-04 14:34:39']]],
                ],
            ],
            [
                'request_number' => '2025-02-0022',
                'user_npk' => '114200',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-02-28 00:00:00',
                'return_date' => '2025-08-04 09:42:50',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1772, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2025-02-28 00:00:00', 'return_at' => '2025-08-04 09:42:50']]],
                ],
            ],
            [
                'request_number' => '2025-03-0009',
                'user_npk' => '309018',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-03-18 00:00:00',
                'return_date' => '2025-03-18 14:33:48',
                'items' => [
                    ['type_id' => 51, 'model_id' => 160, 'reasoning' => null, 'assets' => [['asset_id' => 1995, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2025-03-18 00:00:00', 'return_at' => '2025-03-18 14:33:48']]],
                ],
            ],
            [
                'request_number' => '2025-09-0009',
                'user_npk' => '255513',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2025-09-23 00:00:00',
                'return_date' => '2025-09-23 17:41:52',
                'items' => [
                    ['type_id' => 51, 'model_id' => 145, 'reasoning' => null, 'assets' => [['asset_id' => 1782, 'condition' => 'Bagus', 'location_id' => 221, 'assigned_at' => '2025-09-23 00:00:00', 'return_at' => '2025-09-23 17:41:52']]],
                ],
            ],
            [
                'request_number' => '2026-02-0012',
                'user_npk' => '300317',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-02-20 00:00:00',
                'return_date' => '2026-02-23 09:07:19',
                'items' => [
                    ['type_id' => 60, 'model_id' => 410, 'reasoning' => null, 'assets' => [['asset_id' => 6090, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2026-02-20 00:00:00', 'return_at' => '2026-02-23 09:07:19']]],
                ],
            ],
            [
                'request_number' => '2026-03-0011',
                'user_npk' => '130072',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-03-04 00:00:00',
                'return_date' => '2026-03-13 11:23:28',
                'items' => [
                    ['type_id' => 51, 'model_id' => 158, 'reasoning' => null, 'assets' => [['asset_id' => 1853, 'condition' => 'Bagus', 'location_id' => 121, 'assigned_at' => '2026-03-04 00:00:00', 'return_at' => '2026-03-13 11:23:28']]],
                ],
            ],
            [
                'request_number' => '2026-05-0017',
                'user_npk' => '235330',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-18 00:00:00',
                'return_date' => '2026-05-18 16:35:20',
                'items' => [
                    ['type_id' => 51, 'model_id' => 151, 'reasoning' => null, 'assets' => [['asset_id' => 1759, 'condition' => 'Bagus', 'location_id' => 140, 'assigned_at' => '2026-05-18 00:00:00', 'return_at' => '2026-05-18 16:35:20']]],
                ],
            ],
            [
                'request_number' => '2026-05-0018',
                'user_npk' => '130096',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'return_date' => '2026-05-25 16:18:20',
                'items' => [
                    ['type_id' => 51, 'model_id' => 166, 'reasoning' => null, 'assets' => [['asset_id' => 2018, 'condition' => 'Bagus', 'location_id' => 117, 'assigned_at' => '2026-05-25 00:00:00', 'return_at' => '2026-05-25 16:18:20']]],
                ],
            ],
            [
                'request_number' => '2026-05-0019',
                'user_npk' => '235264',
                'admin_npk' => '225164',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-05-25 00:00:00',
                'return_date' => '2026-05-25 13:58:24',
                'items' => [
                    ['type_id' => 51, 'model_id' => 163, 'reasoning' => null, 'assets' => [['asset_id' => 2005, 'condition' => 'Bagus', 'location_id' => 242, 'assigned_at' => '2026-05-25 00:00:00', 'return_at' => '2026-05-25 13:58:24']]],
                ],
            ],
            [
                'request_number' => '2026-09-0021',
                'user_npk' => '194711',
                'admin_npk' => '053573',
                'return_admin_npk' => '225164',
                'req_type' => 'lt',
                'reasoning' => null,
                'start_date' => '2026-09-14 00:00:00',
                'return_date' => '2026-09-18 17:38:39',
                'items' => [
                    ['type_id' => 51, 'model_id' => 139, 'reasoning' => null, 'assets' => [['asset_id' => 1863, 'condition' => 'Bagus', 'location_id' => 215, 'assigned_at' => '2026-09-14 00:00:00', 'return_at' => '2026-09-18 17:38:39']]],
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

        $existingAssets = [];
        foreach (DB::table('assets')->select(['id', 'status', 'updated_at'])->get() as $assetRow) {
            $existingAssets[(int) $assetRow->id] = [
                'status' => (string) ($assetRow->status ?? 'Tersedia'),
                'updated_at' => $assetRow->updated_at ? substr((string) $assetRow->updated_at, 0, 19) : null,
            ];
        }

        $existingHistoricalKeys = [];
        $existingHistRows = DB::table('request_fulfillments as rf')
            ->join('request_items as ri', 'ri.id', '=', 'rf.request_item_id')
            ->join('requests as r', 'r.id', '=', 'ri.request_id')
            ->join('request_returns as rr', 'rr.id', '=', 'rf.return_id')
            ->whereNotNull('rf.asset_id')
            ->whereNotNull('rf.return_id')
            ->select(['rf.asset_id', 'r.user_id', 'rf.assigned_at', 'rr.completed_at'])
            ->get();
        foreach ($existingHistRows as $eh) {
            $k = (int) $eh->asset_id . '|' . (int) $eh->user_id . '|' . substr((string) $eh->assigned_at, 0, 19) . '|' . substr((string) $eh->completed_at, 0, 19);
            $existingHistoricalKeys[$k] = true;
        }

        $seededRequests = 0;
        $seededAssets = 0;
        $skippedDuplicateOrMissingAsset = 0;
        $skippedMissingUser = 0;
        $nullOrgCount = 0;
        $reassignedNumberCount = 0;

        DB::transaction(function () use (
            $records,
            $employeesByNpk,
            $fallbackAdmin,
            &$existingReqNumbers,
            &$monthSeq,
            $existingAssets,
            &$existingHistoricalKeys,
            &$seededRequests,
            &$seededAssets,
            &$skippedDuplicateOrMissingAsset,
            &$skippedMissingUser,
            &$nullOrgCount,
            &$reassignedNumberCount
        ) {
            $adminConfirmBatch = [];
            $statusLogBatch = [];
            $pendingLifecyclesByAsset = [];

            foreach ($records as $req) {
                $assignee = $employeesByNpk[$req['user_npk']] ?? null;
                if ($assignee === null) {
                    $skippedMissingUser++;
                    $this->command?->warn("ActualHistoricalRequestSeeder: Skipping {$req['request_number']} - employee_id {$req['user_npk']} not found in USER_HRIS.hrd_employee.");
                    continue;
                }

                $userId = (int) $assignee->id;
                $userName = trim((string) ($assignee->employee_name ?? '-')) ?: '-';
                $orgId = $assignee->orgchart_id !== null ? (int) $assignee->orgchart_id : null;

                $filteredItems = [];
                foreach ($req['items'] as $item) {
                    $filteredAssets = [];
                    foreach ($item['assets'] as $assetInfo) {
                        $aid = (int) $assetInfo['asset_id'];
                        $histKey = $aid . '|' . $userId . '|' . $assetInfo['assigned_at'] . '|' . $assetInfo['return_at'];
                        if (!isset($existingAssets[$aid]) || isset($existingHistoricalKeys[$histKey])) {
                            $skippedDuplicateOrMissingAsset++;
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

                if ($orgId === null) {
                    $nullOrgCount++;
                }

                $issuingAdminEmp = $employeesByNpk[$req['admin_npk']] ?? $fallbackAdmin;
                $issuingAdminId = $issuingAdminEmp !== null ? (int) $issuingAdminEmp->id : $userId;

                $returnAdminEmp = $employeesByNpk[$req['return_admin_npk']] ?? $fallbackAdmin ?? $issuingAdminEmp;
                $returnAdminId = $returnAdminEmp !== null ? (int) $returnAdminEmp->id : $issuingAdminId;
                $returnAdminName = trim((string) ($returnAdminEmp?->employee_name ?? 'Admin')) ?: 'Admin';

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
                $returnDate = $req['return_date'];
                $isSt = $req['req_type'] === 'st';
                $newAssetStatus = $isSt ? 'Dipinjam (ST)' : 'Di-assign (LT)';
                $lifecycleActionType = $isSt ? 'Peminjaman' : 'Assignment';
                $returnLifecycleActionType = $isSt ? 'Pengembalian' : 'Pengembalian Assignment';
                $actionTypeLabel = $isSt ? 'Peminjaman (ST)' : 'Assignment (LT)';
                $actionWordLower = $isSt ? 'peminjaman' : 'assignment';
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
                    'status' => 'success',
                    'origin' => 'manual',
                    'opname_id' => null,
                    'created_at' => $startDate,
                    'updated_at' => $returnDate,
                ]);

                $returnId = DB::table('request_returns')->insertGetId([
                    'request_id' => $requestId,
                    'admin_id' => $returnAdminId,
                    'method' => null,
                    'scheduled_date' => null,
                    'location' => null,
                    'proof_url' => null,
                    'is_auto_set' => false,
                    'completed_at' => $returnDate,
                    'created_at' => $returnDate,
                    'updated_at' => $returnDate,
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
                        'updated_at' => $returnDate,
                    ]);

                    $effectiveReasoning = $item['reasoning'] ?? $req['reasoning'];
                    $catatanPart = !empty($effectiveReasoning)
                        ? ' Catatan: ' . rtrim((string) $effectiveReasoning, '.') . '.'
                        : '';
                    $assignNote = "{$actionTypeLabel} {$requestNumber} untuk {$userName} ({$req['user_npk']}).{$catatanPart}";
                    $returnNote = "Pengembalian {$actionTypeLabel} {$requestNumber} dari {$userName} ({$req['user_npk']}).";

                    foreach ($item['assets'] as $assetInfo) {
                        $assetId = (int) $assetInfo['asset_id'];
                        $assignedAt = $assetInfo['assigned_at'];
                        $assetReturnAt = $assetInfo['return_at'];

                        $fulfillmentId = DB::table('request_fulfillments')->insertGetId([
                            'request_item_id' => $requestItemId,
                            'asset_id' => $assetId,
                            'lot_id' => null,
                            'handover_id' => null,
                            'opname_transfer_to_at' => null,
                            'return_id' => $returnId,
                            'opname_transfer_from_at' => null,
                            'quantity_fulfilled' => 1,
                            'assigned_at' => $assignedAt,
                            'created_at' => $assignedAt,
                            'updated_at' => $assetReturnAt,
                        ]);

                        $pendingLifecyclesByAsset[$assetId][] = [
                            'assign' => [
                                'asset_id' => $assetId,
                                'request_id' => $requestId,
                                'fulfillment_id' => $fulfillmentId,
                                'action_type' => $lifecycleActionType,
                                'status' => $newAssetStatus,
                                'condition' => $assetInfo['condition'],
                                'location_id' => $assetInfo['location_id'],
                                'start_date' => $assignedAt,
                                'end_date' => $assetReturnAt,
                                'actor_id' => $userId,
                                'note' => $assignNote,
                                'previous_state' => json_encode(['status' => 'Tersedia'], JSON_UNESCAPED_UNICODE),
                                'new_state' => json_encode([
                                    'status' => $newAssetStatus,
                                    'borrower_id' => $userId,
                                    'request_number' => $requestNumber,
                                ], JSON_UNESCAPED_UNICODE),
                            ],
                            'return' => [
                                'asset_id' => $assetId,
                                'request_id' => $requestId,
                                'fulfillment_id' => $fulfillmentId,
                                'action_type' => $returnLifecycleActionType,
                                'status' => 'Tersedia',
                                'condition' => $assetInfo['condition'],
                                'location_id' => null,
                                'start_date' => $assetReturnAt,
                                'end_date' => null,
                                'actor_id' => $returnAdminId,
                                'note' => $returnNote,
                                'previous_state' => json_encode(['status' => $newAssetStatus], JSON_UNESCAPED_UNICODE),
                                'new_state' => json_encode(['status' => 'Tersedia'], JSON_UNESCAPED_UNICODE),
                            ],
                        ];

                        $histKey = $assetId . '|' . $userId . '|' . $assignedAt . '|' . $assetReturnAt;
                        $existingHistoricalKeys[$histKey] = true;
                        $seededAssets++;
                    }
                }

                $adminConfirmBatch[] = [
                    'request_id' => $requestId,
                    'admin_id' => $issuingAdminId,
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
                    'changed_by' => $issuingAdminId,
                    'note' => $confirmNote,
                    'created_at' => $startDate,
                ];

                $statusLogBatch[] = [
                    'request_id' => $requestId,
                    'status_from' => 'borrow',
                    'status_to' => 'success',
                    'changed_by' => $returnAdminId,
                    'note' => "Seluruh {$actionWordLower} diselesaikan secara manual oleh Admin {$returnAdminName}.",
                    'created_at' => $returnDate,
                ];

                $seededRequests++;
            }

            // Compute chronological end_date for historical Pengembalian lifecycles without mutating active lifecycles
            $lifecycleBatch = [];
            if (!empty($pendingLifecyclesByAsset)) {
                $targetAssetIds = array_keys($pendingLifecyclesByAsset);
                $existingAssignDatesByAsset = [];
                foreach (
                    DB::table('asset_lifecycles')
                        ->whereIn('asset_id', $targetAssetIds)
                        ->whereIn('action_type', ['Assignment', 'Peminjaman'])
                        ->select(['asset_id', 'start_date'])
                        ->get() as $exRow
                ) {
                    $existingAssignDatesByAsset[(int) $exRow->asset_id][] = substr((string) $exRow->start_date, 0, 19);
                }

                foreach ($pendingLifecyclesByAsset as $assetId => $pairs) {
                    usort($pairs, fn ($a, $b) => strcmp($a['assign']['start_date'], $b['assign']['start_date']) ?: strcmp($a['return']['start_date'], $b['return']['start_date']));

                    $allAssignStarts = $existingAssignDatesByAsset[$assetId] ?? [];
                    foreach ($pairs as $pair) {
                        $allAssignStarts[] = $pair['assign']['start_date'];
                    }
                    sort($allAssignStarts);

                    $assetMeta = $existingAssets[$assetId];
                    $isCurrentlyActiveLoan = in_array($assetMeta['status'], ['Di-assign (LT)', 'Dipinjam (ST)'], true);
                    $isCurrentlyDeleted = $assetMeta['status'] === 'Dihapus';

                    foreach ($pairs as $idx => $pair) {
                        $lifecycleBatch[] = $pair['assign'];

                        $retEntry = $pair['return'];
                        $retStart = $retEntry['start_date'];

                        $nextStart = null;
                        if (isset($pairs[$idx + 1])) {
                            $cand = $pairs[$idx + 1]['assign']['start_date'];
                            if ($cand >= $retStart) {
                                $nextStart = $cand;
                            }
                        }
                        if ($nextStart === null) {
                            foreach ($allAssignStarts as $cand) {
                                if ($cand >= $retStart && $cand !== $pair['assign']['start_date']) {
                                    $nextStart = $cand;
                                    break;
                                }
                            }
                        }

                        if ($nextStart !== null) {
                            $retEntry['end_date'] = $nextStart;
                        } elseif ($isCurrentlyActiveLoan) {
                            $retEntry['end_date'] = $retStart;
                        } elseif ($isCurrentlyDeleted) {
                            $retEntry['end_date'] = ($assetMeta['updated_at'] && $assetMeta['updated_at'] >= $retStart)
                                ? $assetMeta['updated_at']
                                : $retStart;
                        }

                        $lifecycleBatch[] = $retEntry;
                    }
                }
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

        $this->command?->info("ActualHistoricalRequestSeeder: Seeded {$seededRequests} request(s) covering {$seededAssets} historical fulfillment(s).");
        if ($skippedDuplicateOrMissingAsset > 0) {
            $this->command?->info("ActualHistoricalRequestSeeder: Skipped {$skippedDuplicateOrMissingAsset} already-seeded/missing asset fulfillment(s).");
        }
        if ($skippedMissingUser > 0) {
            $this->command?->warn("ActualHistoricalRequestSeeder: Skipped {$skippedMissingUser} request(s) due to missing USER_HRIS employee.");
        }
        if ($nullOrgCount > 0) {
            $this->command?->warn("ActualHistoricalRequestSeeder: {$nullOrgCount} seeded request(s) have null org_id (employee orgchart_id is null in USER_HRIS).");
        }
        if ($reassignedNumberCount > 0) {
            $this->command?->warn("ActualHistoricalRequestSeeder: Reassigned {$reassignedNumberCount} request_number(s) to avoid collision with existing requests.");
        }
    }
}
