<?php

return [
    'bulk_create_success' => 'Successfully created :count assets automatically.',
    
    // Model (formerly Barang)
    'model_created' => 'Model successfully added.',
    'model_updated' => 'Model successfully updated.',
    'model_cannot_delete_has_lots' => 'Model cannot be deleted because it still has associated lots.',
    'model_deleted' => 'Model successfully deleted.',
    'bulk_model_updated' => ':count selected models successfully updated.',
    'bulk_model_deleted' => ':count selected models successfully deleted.',
    'bulk_model_deleted_partial' => ":deleted selected models successfully deleted.\n:undeleted models cannot be deleted because they have associated lots.",

    // Backward-compatibility keys for barang
    'barang_created' => 'Model successfully added.',
    'barang_updated' => 'Model successfully updated.',
    'barang_cannot_delete_has_lots' => 'Model cannot be deleted because it still has associated lots.',
    'barang_deleted' => 'Model successfully deleted.',
    'bulk_barang_updated' => ':count selected models successfully updated.',
    'bulk_barang_deleted' => ':count selected models successfully deleted.',
    'bulk_barang_deleted_partial' => ":deleted selected models successfully deleted.\n:undeleted models cannot be deleted because they have associated lots.",

    // LOT
    'lot_created' => 'LOT successfully added.',
    'lot_updated' => 'LOT successfully updated.',
    'lot_cannot_delete_has_units' => 'LOT cannot be deleted because it still has associated assets.',
    'lot_cannot_delete_has_assets' => 'LOT cannot be deleted because it still has associated assets.',
    'lot_deleted' => 'LOT successfully deleted.',
    'bulk_lot_updated' => ':count selected LOTs successfully updated.',
    'bulk_lot_deleted' => ':count selected LOTs successfully deleted.',
    'bulk_lot_deleted_partial' => ":deleted selected LOTs successfully deleted.\n:undeleted LOTs cannot be deleted because they still have associated assets.",
    'bulk_lot_delete_partial_has_units' => ":deleted selected LOTs successfully deleted.\n:undeleted LOTs cannot be deleted because they still have associated assets.",

    // Asset (formerly Unit)
    'asset_created' => 'Asset successfully added.',
    'asset_updated' => 'Asset successfully updated.',
    'asset_cannot_delete_has_history' => 'Asset cannot be deleted because it has borrowing/request history.',
    'asset_deleted' => 'Asset successfully deleted.',
    'bulk_asset_updated' => ':count selected assets successfully updated.',
    'asset_not_borrowable' => 'Only assets with "Available" or "Borrowed" status can be processed for borrowing.',

    // Backward-compatibility keys for unit
    'unit_created' => 'Asset successfully added.',
    'unit_updated' => 'Asset successfully updated.',
    'unit_cannot_delete_has_history' => 'Asset cannot be deleted because it has borrowing/request history.',
    'unit_deleted' => 'Asset successfully deleted.',
    'bulk_unit_updated' => ':count selected assets successfully updated.',
    'unit_not_borrowable' => 'Only assets with "Available" or "Borrowed" status can be processed for borrowing.',

    // Approvals & Borrowing
    'bod_boc_uploaded' => 'BoD/BoC Approval form successfully uploaded and status changed to Deleted.',
    'bulk_bod_boc_approved' => ':count selected assets successfully approved by BoD/BoC and status changed to Deleted.',
    'bod_boc_disapproved' => 'BoD/BoC Disapproval form successfully uploaded and status reverted.',
    'bulk_bod_boc_disapproved' => ':count selected assets rejected by BoD/BoC and status reverted.',
    'borrow_saved' => 'Borrowing data successfully saved.',
    'borrow_completed' => 'Borrowing completed. Asset status returned to Available.',
    'manual_request_recorded' => 'Manual request successfully recorded.',
    'activation_approved' => 'Asset successfully activated.',
    'activation_rejected' => 'Asset activation successfully rejected.',
    'condition_good' => 'Good',
    'condition_damaged' => 'Damaged',
    'condition_total_damage' => 'Total Damage',
    'condition_lost' => 'Lost',
    'lostDocFile' => 'Lost Document Report',

    // Activation Notifications
    'notification_activation_title' => 'New Asset Activation Approval',
    'notification_activation_message' => '[:number] :brand :name has been registered and requires your activation approval.',
    'notification_bulk_activation_title' => 'Bulk Asset Activation Approval',
    'notification_bulk_activation_message' => '[:first - :last] :brand :name (:count units) have been registered and require your activation approval.',
    'notification_bulk_activation_single_message' => '[:number] :brand :name (1 unit) has been registered and requires your activation approval.',
    'notification_activation_approved_title' => 'Asset Activation Approved',
    'notification_activation_approved_message' => '[:number] :brand :name activation was approved by :actor. Status is now Available.',
    'notification_activation_approved_expired_message' => '[:number] :brand :name activation was approved by :actor. Status is now License Expired.',
    'notification_activation_rejected_title' => 'Asset Activation Rejected',
    'notification_activation_rejected_message' => '[:number] :brand :name activation was rejected by :actor. Status is now Verification Rejected.',

    // Low Stock Alert
    'notification_low_stock_title' => 'Minimum Stock Alert',
    'notification_low_stock_message' => '[:number] :brand :name stock is currently :current :uom, which has reached or fallen below the minimum threshold (:threshold :uom).',

    // Marked as Total Damage Notification
    'notification_marked_total_damage_title' => 'Asset Marked as Total Damage',
    'notification_marked_total_damage_message' => '[:number] :brand :name was marked as total damage by :actor. Review and update the status to Total Damage if appropriate.',

    // Deactivation Notifications
    'notification_deactivation_title' => 'Asset Deletion Approval',
    'notification_deactivation_message' => '[:number] :brand :name has been submitted for deletion (:condition) and requires your approval.',
    'notification_bulk_deactivation_title' => 'Bulk Asset Deletion Approval',
    'notification_bulk_deactivation_message' => ':count units of :brand :name have been submitted for deletion (:condition) and require your approval.',
    'notification_status_approved_title' => 'Asset Deletion Approved',
    'notification_status_approved_message' => '[:number] :brand :name deletion was approved by :actor. Status is now Pending:BoD/BoC.',
    'notification_status_rejected_title' => 'Asset Deletion Rejected',
    'notification_status_rejected_message' => '[:number] :brand :name deletion was rejected by :actor. Status reverted to :status and condition to :condition.',

    // Software License Expiration Notifications
    'renewal_reminder_suffix' => 'Day(s)',
    'renewal_reminder_disabled' => 'No reminder',
    'notification_license_expiring_title' => 'Software License Expiring Soon',
    'notification_license_expiring_message' => '[:number] :brand :name license will expire in :days days. Please coordinate renewal.',
    'notification_license_expiring_today_title' => 'Software License Expiring Today',
    'notification_license_expiring_today_message' => '[:number] :brand :name license expires today. Please coordinate renewal.',
    'notification_license_expired_title' => 'Software License Expired',
    'notification_license_expired_message' => '[:number] :brand :name license has expired. Status has been changed to License Expired.',

    // Asset Opname Messages & Notifications
    'opname_recorded_match' => 'Asset Opname verified: asset data matches physical state.',
    'opname_recorded_physical' => 'Asset Opname verified and physical attributes updated.',
    'opname_recorded_unrecorded_return' => 'Asset returned to storage and active assignment closed.',
    'opname_recorded_invalid_assignment' => 'Asset flagged as Invalid Assignment and added to the Opname Follow-Up List.',
    'opname_recorded_direct_transfer' => 'Assignment (LT) transferred immediately based on Asset Opname.',
    'opname_recorded_dm_approval' => 'High-risk assignment transfer submitted for IFS Manager approval.',
    'opname_reclaimed_success' => 'Asset reclaimed to storage and Invalid Assignment resolved.',
    'opname_transfer_approved' => 'Opname LT assignment transfer approved.',
    'opname_transfer_rejected' => 'Opname LT assignment transfer rejected.',
    'software_not_scannable' => 'Asset with that category is not possible to be scanned.',

    'notification_opname_direct_transfer_user_title' => 'Asset Assignment Updated via Opname',
    'notification_opname_direct_transfer_from_message' => '[:number] :brand :name was transferred from you to :to_user during Asset Opname.',
    'notification_opname_direct_transfer_to_message' => '[:number] :brand :name is now assigned (LT) to you from :from_user via Asset Opname.',
    'notification_opname_direct_transfer_dm_title' => 'Asset Opname Direct LT Transfer',
    'notification_opname_direct_transfer_dm_message' => '[:number] :brand :name was transferred from :from_user to :to_user by :auditor during Asset Opname.',

    'notification_opname_approval_dm_title' => 'Opname LT Transfer Approval Needed',
    'notification_opname_approval_dm_message' => '[:number] :brand :name was found with :to_user (assigned to :from_user) during Opname and requires your approval.',
    'notification_opname_approval_user_title' => 'Asset Assignment Transfer Pending Approval',
    'notification_opname_approval_user_message' => '[:number] :brand :name transfer from :from_user to :to_user was submitted during Asset Opname and is awaiting IFS Manager approval.',

    'notification_opname_decision_approved_title' => 'Opname LT Transfer Approved',
    'notification_opname_decision_approved_message' => '[:number] :brand :name transfer from :from_user to :to_user was approved by :actor.',
    'notification_opname_decision_rejected_title' => 'Opname LT Transfer Rejected',
    'notification_opname_decision_rejected_message' => '[:number] :brand :name transfer from :from_user to :to_user was rejected by :actor. Asset remains assigned to :from_user.',
];
