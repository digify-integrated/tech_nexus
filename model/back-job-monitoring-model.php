<?php
/**
* Class BackJobMonitoringModel
*
* The BackJobMonitoringModel class handles bank account type related operations and interactions.
*/
class BackJobMonitoringModel {
    public $db;

    public function __construct(DatabaseModel $db) {
        $this->db = $db;
    }

    # -------------------------------------------------------------
    #   Update methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: updateBackJobMonitoring
    # Description: Updates the bank account type.
    #
    # Parameters:
    # - $p_backjob_monitoring_id (int): The bank account type ID.
    # - $p_backjob_monitoring_name (string): The bank account type name.
    # - $p_last_log_by (int): The last logged user.
    #
    # Returns: None
    #
    # -------------------------------------------------------------
    public function updateBackJobMonitoring($p_backjob_monitoring_id, $p_type, $p_product_id, $p_sales_proposal_id, $p_warranty_source, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoring(:p_backjob_monitoring_id, :p_type, :p_product_id, :p_sales_proposal_id, :p_warranty_source, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_type', $p_type, PDO::PARAM_STR);
        $stmt->bindValue(':p_product_id', $p_product_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_sales_proposal_id', $p_sales_proposal_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_warranty_source', $p_warranty_source, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringUnitImage($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringUnitImage(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringUnitBack($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringUnitBack(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringUnitLeft($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringUnitLeft(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringUnitRight($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringUnitRight(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringUnitInterior($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringUnitInterior(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringOutgoingChecklist($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringOutgoingChecklist(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringQualityControlForm($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringQualityControlForm(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringApprovalForm($p_backjob_monitoring_id, $p_unit_image, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringApprovalForm(:p_backjob_monitoring_id, :p_unit_image, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_unit_image', $p_unit_image, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    public function updateBackJobMonitoringJobOrder($p_backjob_monitoring_id, $p_backjob_monitoring_job_order_id, $p_progress, $p_contractor_id, $p_work_center_id, $p_completion_date, $p_cost, $p_job_order, $p_planned_start_date, $p_planned_finish_date, $p_date_started, $p_remarks, $p_company_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringJobOrder(:p_backjob_monitoring_id, :p_backjob_monitoring_job_order_id, :p_progress, :p_contractor_id, :p_work_center_id, :p_completion_date, :p_cost, :p_job_order, :p_planned_start_date, :p_planned_finish_date, :p_date_started, :p_remarks, :p_company_id, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_backjob_monitoring_job_order_id', $p_backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_progress', $p_progress, PDO::PARAM_STR);
        $stmt->bindValue(':p_contractor_id', $p_contractor_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_work_center_id', $p_work_center_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_completion_date', $p_completion_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_cost', $p_cost, PDO::PARAM_STR);
        $stmt->bindValue(':p_job_order', $p_job_order, PDO::PARAM_STR);
        $stmt->bindValue(':p_planned_start_date', $p_planned_start_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_planned_finish_date', $p_planned_finish_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_date_started', $p_date_started, PDO::PARAM_STR);
        $stmt->bindValue(':p_remarks', $p_remarks, PDO::PARAM_STR);
        $stmt->bindValue(':p_company_id', $p_company_id, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAdditionalJobOrder($p_backjob_monitoring_id, $p_backjob_monitoring_additional_job_order_id, $p_progress, $p_contractor_id, $p_work_center_id, $p_completion_date, $p_cost, $p_job_order_number, $p_job_order_date, $p_particulars, $p_planned_start_date, $p_planned_finish_date, $p_date_started, $p_remarks, $p_company_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAdditionalJobOrder(:p_backjob_monitoring_id, :p_backjob_monitoring_additional_job_order_id, :p_progress, :p_contractor_id, :p_work_center_id, :p_completion_date, :p_cost, :p_job_order_number, :p_job_order_date, :p_particulars, :p_planned_start_date, :p_planned_finish_date, :p_date_started, :p_remarks, :p_company_id, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_backjob_monitoring_additional_job_order_id', $p_backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_progress', $p_progress, PDO::PARAM_STR);
        $stmt->bindValue(':p_contractor_id', $p_contractor_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_work_center_id', $p_work_center_id, PDO::PARAM_STR);
        $stmt->bindValue(':p_completion_date', $p_completion_date, PDO::PARAM_INT);
        $stmt->bindValue(':p_cost', $p_cost, PDO::PARAM_STR);
        $stmt->bindValue(':p_job_order_number', $p_job_order_number, PDO::PARAM_STR);
        $stmt->bindValue(':p_job_order_date', $p_job_order_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_particulars', $p_particulars, PDO::PARAM_STR);
        $stmt->bindValue(':p_planned_start_date', $p_planned_start_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_planned_finish_date', $p_planned_finish_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_date_started', $p_date_started, PDO::PARAM_STR);
        $stmt->bindValue(':p_remarks', $p_remarks, PDO::PARAM_STR);
        $stmt->bindValue(':p_company_id', $p_company_id, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

     public function updateBackjobJobOrderExpenseCreatedDate($backjob_monitoring_job_order_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_job_order SET expense_created = NOW(), last_log_by = :p_last_log_by WHERE backjob_monitoring_job_order_id = :backjob_monitoring_job_order_id');
        $stmt->bindValue(':backjob_monitoring_job_order_id', $backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackjobMonitoringJobOrderPaid($backjob_monitoring_job_order_id, $p_reference_number, $p_payment_date, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_job_order SET payment_reference_no = :p_reference_number, payment_date = :p_payment_date, last_log_by = :p_last_log_by WHERE backjob_monitoring_job_order_id = :backjob_monitoring_job_order_id');
        $stmt->bindValue(':backjob_monitoring_job_order_id', $backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_reference_number', $p_reference_number, PDO::PARAM_STR);
        $stmt->bindValue(':p_payment_date', $p_payment_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackjobMonitoringJobOrderPaidCancel($backjob_monitoring_job_order_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_job_order SET payment_cancellation_date = NOW(), last_log_by = :p_last_log_by WHERE backjob_monitoring_job_order_id = :backjob_monitoring_job_order_id');
        $stmt->bindValue(':backjob_monitoring_job_order_id', $backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackjobMonitoringAdditionalJobOrderPaid($backjob_monitoring_additional_job_order_id, $p_reference_number, $p_payment_date, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_additional_job_order SET payment_reference_no = :p_reference_number, payment_date = :p_payment_date, last_log_by = :p_last_log_by WHERE backjob_monitoring_additional_job_order_id = :backjob_monitoring_additional_job_order_id');
        $stmt->bindValue(':backjob_monitoring_additional_job_order_id', $backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_reference_number', $p_reference_number, PDO::PARAM_STR);
        $stmt->bindValue(':p_payment_date', $p_payment_date, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackjobMonitoringAdditionalJobOrderPaidCancel($backjob_monitoring_additional_job_order_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_additional_job_order SET payment_cancellation_date = NOW(), last_log_by = :p_last_log_by WHERE backjob_monitoring_additional_job_order_id = :backjob_monitoring_additional_job_order_id');
        $stmt->bindValue(':backjob_monitoring_additional_job_order_id', $backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackjobAdditionalJobOrderExpenseCreatedDate($backjob_monitoring_additional_job_order_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('UPDATE backjob_monitoring_additional_job_order SET expense_created = NOW(), last_log_by = :p_last_log_by WHERE backjob_monitoring_additional_job_order_id = :backjob_monitoring_additional_job_order_id');
        $stmt->bindValue(':backjob_monitoring_additional_job_order_id', $backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsReleased($p_backjob_monitoring_id, $p_status, $p_release_remarks, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsReleased(:p_backjob_monitoring_id, :p_status, :p_release_remarks, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_release_remarks', $p_release_remarks, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsCancelled($p_backjob_monitoring_id, $p_status, $p_cancellation_reason, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsCancelled(:p_backjob_monitoring_id, :p_status, :p_cancellation_reason, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_cancellation_reason', $p_cancellation_reason, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsApproved($p_backjob_monitoring_id, $p_status, $p_approval_remarks, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsApproved(:p_backjob_monitoring_id, :p_status, :p_approval_remarks, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_approval_remarks', $p_approval_remarks, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

     public function createBackjobJobOrderEntry($p_backjob_monitoring_id, $p_job_order_id, $p_entry_type, $debit_company_id, $p_company_id, $p_cost, $p_markup, $p_sold_status, $p_last_log_by): void {
        $stmt = $this->db->getConnection()->prepare('CALL createBackjobJobOrderEntry(:p_backjob_monitoring_id, :p_job_order_id, :p_entry_type, :debit_company_id, :p_company_id, :p_cost, :p_markup, :p_sold_status, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_STR);
        $stmt->bindValue(':p_job_order_id', $p_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_entry_type', $p_entry_type, PDO::PARAM_STR);
        $stmt->bindValue(':debit_company_id', $debit_company_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_company_id', $p_company_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_cost', $p_cost, PDO::PARAM_STR);
        $stmt->bindValue(':p_markup', $p_markup, PDO::PARAM_STR);
        $stmt->bindValue(':p_sold_status', $p_sold_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

     public function createBackjobJobOrderFOCEntry($p_backjob_monitoring_id, $p_job_order_id, $p_entry_type, $p_company_id, $p_cost, $p_last_log_by): void {
        $stmt = $this->db->getConnection()->prepare('CALL createBackjobJobOrderFOCEntry(:p_backjob_monitoring_id, :p_job_order_id, :p_entry_type, :p_company_id, :p_cost, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_STR);
        $stmt->bindValue(':p_job_order_id', $p_job_order_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_entry_type', $p_entry_type, PDO::PARAM_STR);
        $stmt->bindValue(':p_company_id', $p_company_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_cost', $p_cost, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsDraft($p_backjob_monitoring_id, $p_status, $p_set_to_draft_reason, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsDraft(:p_backjob_monitoring_id, :p_status, :p_set_to_draft_reason, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_set_to_draft_reason', $p_set_to_draft_reason, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsForApproval($p_backjob_monitoring_id, $p_status, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsForApproval(:p_backjob_monitoring_id, :p_status, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsOnProcess($p_backjob_monitoring_id, $p_status, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsOnProcess(:p_backjob_monitoring_id, :p_status, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function updateBackJobMonitoringAsReadyForRelease($p_backjob_monitoring_id, $p_status, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsReadyForRelease(:p_backjob_monitoring_id, :p_status, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    public function updateBackJobMonitoringAsForDR($p_backjob_monitoring_id, $p_status, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateBackJobMonitoringAsForDR(:p_backjob_monitoring_id, :p_status, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_status', $p_status, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }
    
    public function updateSalesProposalBackjobProgress($p_backjob_monitoring_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL updateSalesProposalBackjobProgress(:p_backjob_monitoring_id, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Insert methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: insertBackJobMonitoring
    # Description: Inserts the bank account type.
    #
    # Parameters:
    # - $p_backjob_monitoring_name (string): The bank account type name.
    # - $p_last_log_by (int): The last logged user.
    #
    # Returns: String
    #
    # -------------------------------------------------------------
    public function insertBackJobMonitoring($p_type, $p_product_id, $p_sales_proposal_id, $p_warranty_source, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare(
            'CALL insertBackJobMonitoring(:p_type, :p_product_id, :p_sales_proposal_id, :p_warranty_source, :p_last_log_by, @p_backjob_monitoring_id)'
        );
    
        // Remove spaces after parameter names
        $stmt->bindValue(':p_type', $p_type, PDO::PARAM_STR);
        $stmt->bindValue(':p_product_id', $p_product_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_sales_proposal_id', $p_sales_proposal_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_warranty_source', $p_warranty_source, PDO::PARAM_STR);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
    
        $stmt->execute();
    
        $result = $this->db->getConnection()->query("SELECT @p_backjob_monitoring_id AS p_backjob_monitoring_id");
        $p_backjob_monitoring_id = $result->fetch(PDO::FETCH_ASSOC)['p_backjob_monitoring_id'];
    
        return $p_backjob_monitoring_id;
    }
    
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Check exist methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: checkBackJobMonitoringExist
    # Description: Checks if a bank account type exists.
    #
    # Parameters:
    # - $p_backjob_monitoring_id (int): The bank account type ID.
    #
    # Returns: The result of the query as an associative array.
    #
    # -------------------------------------------------------------
    public function checkBackJobMonitoringExist($p_backjob_monitoring_id) {
        $stmt = $this->db->getConnection()->prepare('CALL checkBackJobMonitoringExist(:p_backjob_monitoring_id)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Delete methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteBackJobMonitoring
    # Description: Deletes the bank account type.
    #
    # Parameters:
    # - $p_backjob_monitoring_id (int): The bank account type ID.
    #
    # Returns: None
    #
    # -------------------------------------------------------------
    public function deleteBackJobMonitoring($p_backjob_monitoring_id) {
        $stmt = $this->db->getConnection()->prepare('CALL deleteBackJobMonitoring(:p_backjob_monitoring_id)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    
    public function deleteBackJobMonitoringJobOrder($p_backjob_monitoring_job_order_id) {
        $stmt = $this->db->getConnection()->prepare('CALL deleteBackJobMonitoringJobOrder(:p_backjob_monitoring_job_order_id)');
        $stmt->bindValue(':p_backjob_monitoring_job_order_id', $p_backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->execute();
    }

    public function deleteBackJobMonitoringAdditionalJobOrder($p_backjob_monitoring_additional_job_order_id) {
        $stmt = $this->db->getConnection()->prepare('CALL deleteBackJobMonitoringAdditionalJobOrder(:p_backjob_monitoring_additional_job_order_id)');
        $stmt->bindValue(':p_backjob_monitoring_additional_job_order_id', $p_backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->execute();
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Get methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getBackJobMonitoring
    # Description: Retrieves the details of a bank account type.
    #
    # Parameters:
    # - $p_backjob_monitoring_id (int): The bank account type ID.
    #
    # Returns:
    # - An array containing the bank account type details.
    #
    # -------------------------------------------------------------
    public function getBackJobMonitoring($p_backjob_monitoring_id) {
        $stmt = $this->db->getConnection()->prepare('CALL getBackJobMonitoring(:p_backjob_monitoring_id)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getBackJobMonitoringCostTotal($backjobMonitoringID) {
        $sql = '
            SELECT 
                (SELECT COALESCE(SUM(cost), 0) 
                FROM backjob_monitoring_job_order 
                WHERE backjob_monitoring_id = :backjob_monitoring_id_1)
                +
                (SELECT COALESCE(SUM(cost), 0) 
                FROM backjob_monitoring_additional_job_order 
                WHERE backjob_monitoring_id = :backjob_monitoring_id_2) 
            AS total_cost
        ';

        $stmt = $this->db->getConnection()->prepare($sql);
        $stmt->bindValue(':backjob_monitoring_id_1', $backjobMonitoringID, PDO::PARAM_INT);
        $stmt->bindValue(':backjob_monitoring_id_2', $backjobMonitoringID, PDO::PARAM_INT);
        $stmt->execute();

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return (float) ($result['total_cost'] ?? 0);
    }

    public function getBackJobMonitoringJobOrder($p_backjob_monitoring_job_order_id) {
        $stmt = $this->db->getConnection()->prepare('CALL getBackJobMonitoringJobOrder(:p_backjob_monitoring_job_order_id)');
        $stmt->bindValue(':p_backjob_monitoring_job_order_id', $p_backjob_monitoring_job_order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getBackJobMonitoringAdditionalJobOrder($p_backjob_monitoring_additional_job_order_id) {
        $stmt = $this->db->getConnection()->prepare('CALL getBackJobMonitoringAdditionalJobOrder(:p_backjob_monitoring_additional_job_order_id)');
        $stmt->bindValue(':p_backjob_monitoring_additional_job_order_id', $p_backjob_monitoring_additional_job_order_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getBackJobMonitoringJobOrderList($p_sales_proposal_id) {
        $stmt = $this->db->getConnection()->prepare('SELECT * FROM sales_proposal_job_order WHERE sales_proposal_id = :p_sales_proposal_id AND progress = "100" AND backjob = "No" AND (expense_created IS NULL OR expense_created = "")');
        $stmt->bindValue(':p_sales_proposal_id', $p_sales_proposal_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBackJobMonitoringAdditionalJobOrderList($p_sales_proposal_id) {
        $stmt = $this->db->getConnection()->prepare('SELECT * FROM sales_proposal_additional_job_order WHERE sales_proposal_id = :p_sales_proposal_id AND progress = "100" AND backjob = "No" AND (expense_created IS NULL OR expense_created = "")');
        $stmt->bindValue(':p_sales_proposal_id', $p_sales_proposal_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function loadBackJobMonitoringJobOrder($p_backjob_monitoring_id, $p_sales_proposal_id, $p_last_log_by) {
        $stmt = $this->db->getConnection()->prepare('CALL loadBackJobMonitoringJobOrder(:p_backjob_monitoring_id, :p_sales_proposal_id, :p_last_log_by)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_sales_proposal_id', $p_sales_proposal_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_last_log_by', $p_last_log_by, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Generate methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: generateBackJobMonitoringOptions
    # Description: Generates the bank account type options.
    #
    # Parameters:None
    #
    # Returns: String.
    #
    # -------------------------------------------------------------
    public function generateBackJobMonitoringOptions() {
        $stmt = $this->db->getConnection()->prepare('CALL generateBackJobMonitoringOptions()');
        $stmt->execute();
        $options = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $htmlOptions = '';
        foreach ($options as $row) {
            $bankAccountTypeID = $row['backjob_monitoring_id'];
            $sales_proposal_number = $row['sales_proposal_number'];
            $type = $row['type'];
            $stock_number = $row['stock_number'];
            $description = $row['description'];

            if($type == 'Warranty'){
                $htmlOptions .= '<option value="' . htmlspecialchars($bankAccountTypeID, ENT_QUOTES) . '">Warranty - ' . $stock_number .' - '. $description .'</option>';
            }
            else if($type == 'FOC Repair/Warranty'){
                $htmlOptions .= '<option value="' . htmlspecialchars($bankAccountTypeID, ENT_QUOTES) . '">FOC Repair/Warranty - ' . $stock_number .' - '. $description .'</option>';
            }
            else{
                $htmlOptions .= '<option value="' . htmlspecialchars($bankAccountTypeID, ENT_QUOTES) . '">Back Job - ' . $sales_proposal_number .'</option>';
            }
        }

        return $htmlOptions;
    }

    public function getBackJobMonitoringJobOrderCount($p_backjob_monitoring_id, $p_type): mixed {
        $stmt = $this->db->getConnection()->prepare('CALL getBackJobMonitoringJobOrderCount(:p_backjob_monitoring_id, :p_type)');
        $stmt->bindValue(':p_backjob_monitoring_id', $p_backjob_monitoring_id, PDO::PARAM_INT);
        $stmt->bindValue(':p_type', $p_type, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    # -------------------------------------------------------------
}
?>