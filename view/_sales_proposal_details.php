<?php
   
  $updateSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 118);
  $forInitialApproval = $userModel->checkSystemActionAccessRights($user_id, 122);
  $cancelSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 123);
  $initialApproveSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 124);
  $forCISalesProposal = $userModel->checkSystemActionAccessRights($user_id, 125);
  $proceedSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 126);
  $rejectSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 127);
  $setToDraftSalesProposal = $userModel->checkSystemActionAccessRights($user_id, 129);
  $viewSalesProposalProductCost = $userModel->checkSystemActionAccessRights($user_id, 130);
  $tagCIAsComplete = $userModel->checkSystemActionAccessRights($user_id, 135);
  $tagSalesProposalForDR = $userModel->checkSystemActionAccessRights($user_id, 134);
  $approveInstallmentSales = $userModel->checkSystemActionAccessRights($user_id, 143);
  $tagChangeRequestAsComplete = $userModel->checkSystemActionAccessRights($user_id, 145);
  $tagChangeRequestForReview = $userModel->checkSystemActionAccessRights($user_id, 166);
  $viewSalesProposalCIReportTab = $userModel->checkSystemActionAccessRights($user_id, 221);
  $addSalesProposalApprovalCondition = $userModel->checkSystemActionAccessRights($user_id, 227);
  $uploadCreditAdvice = $userModel->checkSystemActionAccessRights($user_id, 236);

  $checkCustomerExist = $customerModel->checkCustomerExist($customerID);
  $total = $checkCustomerExist['total'] ?? 0;
  
  $customerDetails = $customerModel->getPersonalInformation($customerID);
  $customerName = $customerDetails['file_as'] ?? null;

  $customerPrimaryAddress = $customerModel->getCustomerPrimaryAddress($customerID);
  $customerAddress = $customerPrimaryAddress['address'] . ', ' . $customerPrimaryAddress['city_name'] . ', ' . $customerPrimaryAddress['state_name'] . ', ' . $customerPrimaryAddress['country_name'];

  $customerContactInformation = $customerModel->getCustomerPrimaryContactInformation($customerID);
  $customerMobile = !empty($customerContactInformation['mobile']) ? $customerContactInformation['mobile'] : '--';
  $customerTelephone = !empty($customerContactInformation['telephone']) ? $customerContactInformation['telephone'] : '--';
  $customerEmail = !empty($customerContactInformation['email']) ? $customerContactInformation['email'] : '--';

  $ciExist = $customerModel->checkCISalesProposalExist($salesProposalID, $customerID)['total'] ?? 0;

  if($total == 0){
    header('location: 404.php');
    exit;
  }

  $checkSalesProposalExist = $salesProposalModel->checkSalesProposalExist($salesProposalID);
  $total = $checkSalesProposalExist['total'] ?? 0;

  if($total == 0){
    header('location: 404.php');
    exit;
  }

  $salesProposalDetails = $salesProposalModel->getSalesProposal($salesProposalID);  
  $salesProposalStatus = $salesProposalDetails['sales_proposal_status'];
  $initialApprovingOfficer = $salesProposalDetails['initial_approving_officer'];
  $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
  $creditAdvice = $salesProposalDetails['credit_advice'];
  $clientConfirmation = $salesProposalDetails['client_confirmation'];
  $transactionType = $salesProposalDetails['transaction_type'];
  $ciStatus = $salesProposalDetails['ci_status'];
  $outgoingChecklist = $salesProposalDetails['outgoing_checklist'];
  $unitImage = $salesProposalDetails['unit_image'];
  $unitBack = $salesProposalDetails['unit_back'];
  $unitLeft = $salesProposalDetails['unit_left'];
  $unitRight = $salesProposalDetails['unit_right'];
  $unitInterior = $salesProposalDetails['unit_interior'];
  $productType = $salesProposalDetails['product_type'];
  $forRegistration = $salesProposalDetails['for_registration'];
  $forTransfer = $salesProposalDetails['for_transfer'];
  $forChangeColor = $salesProposalDetails['for_change_color'];
  $forChangeBody = $salesProposalDetails['for_change_body'];
  $forChangeEngine = $salesProposalDetails['for_change_engine'];
  $changeRequestStatus = $salesProposalDetails['change_request_status'];
  $installmentSalesStatus = $salesProposalDetails['installment_sales_status'] ?? null;
  $installmentSalesStatus = $salesProposalDetails['installment_sales_status'] ?? null;
  $initialApprovalDate = $systemModel->checkDate('empty', $salesProposalDetails['initial_approval_date'], '', 'm/d/Y h:i:s a', '');
  $approvalDate = $systemModel->checkDate('empty', $salesProposalDetails['approval_date'], '', 'm/d/Y h:i:s a', '');
  $forCIDate = $systemModel->checkDate('empty', $salesProposalDetails['for_ci_date'], '', 'm/d/Y h:i:s a', '');
  $ci_completion_date = $systemModel->checkDate('empty', $salesProposalDetails['ci_completion_date'], '', 'm/d/Y h:i:s a', '');
  $ci_recommendation_date = $systemModel->checkDate('empty', $salesProposalDetails['ci_recommendation_date'], '', 'm/d/Y h:i:s a', '');
  if(!empty($salesProposalDetails['created_date'])){
    $createdDate = $systemModel->checkDate('empty', $salesProposalDetails['created_date'], '', 'm/d/Y h:i:s a', '');
  }
  else{
    $createdDate = $systemModel->checkDate('empty', date('m/d/Y h:i:s a'), '', 'm/d/Y h:i:s a', '');
  }
  $salesProposalStatusBadge = $salesProposalModel->getSalesProposalStatus($salesProposalStatus);
  $additionalJobOrderCount = $salesProposalModel->countSalesProposalAdditionalJobOrder($salesProposalID);
?>


<div class="row">
  <div class="col-md-3">
    <div class="card">
      <div class="card-body">
       <ul class="nav flex-column nav-pills nav-pills-locked" id="v-pills-tab" role="tablist" aria-orientation="vertical">
          <li>
            <a class="nav-link active"
              id="sales-proposal-tab-1"
              data-bs-toggle="pill"
              href="#v-basic-details"
              role="tab"
              aria-controls="v-basic-details"
              aria-selected="true"
              data-step="proposal">
              Basic Details
            </a>
          </li>

          <li>
            <a class="nav-link d-none"
              id="sales-proposal-tab-2"
              data-bs-toggle="pill"
              href="#v-unit-details"
              role="tab"
              aria-controls="v-unit-details"
              aria-selected="false"
              data-step="unit">
              Unit Details
            </a>
          </li>

          <li>
            <a class="nav-link d-none"
              id="sales-proposal-tab-3"
              data-bs-toggle="pill"
              href="#v-fuel-details"
              role="tab"
              aria-controls="v-fuel-details"
              aria-selected="false"
              data-step="fuel">
              Fuel Details
            </a>
          </li>

          <li>
            <a class="nav-link d-none"
              id="sales-proposal-tab-4"
              data-bs-toggle="pill"
              href="#v-refinancing-details"
              role="tab"
              aria-controls="v-refinancing-details"
              aria-selected="false"
              data-step="refinancing">
              Refinancing Details
            </a>
          </li>

          <li>
            <a class="nav-link d-none"
              id="sales-proposal-tab-5"
              data-bs-toggle="pill"
              href="#v-pms-details"
              role="tab"
              aria-controls="v-pms-details"
              aria-selected="false"
              data-step="pms">
              PMS Details
            </a>
          </li>

          <li>
            <a class="nav-link d-none"
              id="sales-proposal-tab-6"
              data-bs-toggle="pill"
              href="#v-parts-requested"
              role="tab"
              aria-controls="v-parts-requested"
              aria-selected="false"
              data-step="partsRequested">
              PMS Requested Parts
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-7"
              data-bs-toggle="pill"
              href="#v-job-order"
              role="tab"
              aria-controls="v-job-order"
              aria-selected="false"
              data-step="jobOrder">
              Job Order
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-8"
              data-bs-toggle="pill"
              href="#v-pricing-computation"
              role="tab"
              aria-controls="v-pricing-computation"
              aria-selected="false"
              data-step="pricing">
              Pricing Computation
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-9"
              data-bs-toggle="pill"
              href="#v-other-charges"
              role="tab"
              aria-controls="v-other-charges"
              aria-selected="false"
              data-step="otherCharges">
              Other Charges
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-10"
              data-bs-toggle="pill"
              href="#v-renewal-amount"
              role="tab"
              aria-controls="v-renewal-amount"
              aria-selected="false"
              data-step="renewal">
              Renewal Amount
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-11"
              data-bs-toggle="pill"
              href="#v-amount-of-deposit"
              role="tab"
              aria-controls="v-amount-of-deposit"
              aria-selected="false"
              data-step="deposit">
              Amount of Deposit
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-12"
              data-bs-toggle="pill"
              href="#v-additional-job-order"
              role="tab"
              aria-controls="v-additional-job-order"
              aria-selected="false"
              data-step="additionalJobOrder">
              Additional Job Order
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-13"
              data-bs-toggle="pill"
              href="#v-parts-issued"
              role="tab"
              aria-controls="v-parts-issued"
              aria-selected="false"
              data-step="partsIssued">
              Issued Parts
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-14"
              data-bs-toggle="pill"
              href="#v-confirmations"
              role="tab"
              aria-controls="v-confirmations"
              aria-selected="false"
              data-step="approvals">
              Confirmations
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-15"
              data-bs-toggle="pill"
              href="#v-remarks"
              role="tab"
              aria-controls="v-remarks"
              aria-selected="false"
              data-step="remarks">
              Remarks
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-16"
              data-bs-toggle="pill"
              href="#v-set-to-draft-files"
              role="tab"
              aria-controls="v-set-to-draft-files"
              aria-selected="false"
              data-step="set-to-draft-files">
              Set To Draft Files
            </a>
          </li>

          <li class="">
            <a class="nav-link"
              id="sales-proposal-tab-17"
              data-bs-toggle="pill"
              href="#v-ci-report"
              role="tab"
              aria-controls="v-ci-report"
              aria-selected="false"
              data-step="ciReport">
              CI Report
            </a>
          </li>

          <li class="">
            <a class="nav-link"
              id="sales-proposal-tab-18"
              data-bs-toggle="pill"
              href="#v-approval-condition"
              role="tab"
              aria-controls="v-approval-condition"
              aria-selected="false"
              data-step="approvalCondition">
              Approval Condition
            </a>
          </li>

          <li>
            <a class="nav-link"
              id="sales-proposal-tab-19"
              data-bs-toggle="pill"
              href="#v-summary"
              role="tab"
              aria-controls="v-summary"
              aria-selected="false"
              data-step="summary">
              Summary
            </a>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-9">
    <div class="card">
      <div class="card-body">
        <div class="tab-content">
          <div class="d-flex wizard justify-content-between mb-3">
            <div class="first">
              <a href="javascript:void(0);" id="first-step" class="btn btn-secondary disabled">First</a>
            </div>
            <div class="d-flex">
              <?php
                $action = '';

                if($salesProposalStatus == 'Draft'){
                  echo '  <div class="previous me-2 d-none" id="add-sales-proposal-job-order-button">
                            <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-job-order-offcanvas" aria-controls="sales-proposal-job-order-offcanvas" id="add-sales-proposal-job-order">Add Job Order</button>
                          </div>';

                  echo '  <div class="previous me-2 d-none" id="add-sales-proposal-pms-parts-button">
                            <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-pms-parts-offcanvas" aria-controls="sales-proposal-pms-parts-offcanvas" id="add-sales-proposal-pms-parts">Add Requested Parts</button>
                          </div>';

                  echo '  <div class="previous me-2 d-none" id="add-sales-proposal-deposit-amount-button">
                            <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-deposit-amount-offcanvas" aria-controls="sales-proposal-deposit-amount-offcanvas" id="add-sales-proposal-deposit-amount">Add Amount of Deposit</button>
                          </div>';
                }

                if($addSalesProposalApprovalCondition['total'] > 0 && empty($ci_recommendation_date) && !empty($ci_completion_date)){
                  echo '  <div class="previous me-2 d-none" id="add-sales-proposal-condition-button">
                            <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-condition-offcanvas" aria-controls="sales-proposal-condition-offcanvas" id="add-sales-proposal-condition">Add Approval Condition</button>
                          </div>';
                }

                if($salesProposalStatus != 'Rejected' && $salesProposalStatus != 'Cancelled' && $salesProposalStatus != 'Ready For Release' && $salesProposalStatus != 'Released'){
                  echo '  <div class="previous me-2 d-none" id="add-sales-proposal-additional-job-order-button">
                            <button class="btn btn-primary me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-additional-job-order-offcanvas" aria-controls="sales-proposal-additional-job-order-offcanvas" id="add-sales-proposal-additional-job-order">Add Additional Job Order</button>
                          </div>';
                }

                if($salesProposalStatus == 'Draft' && $tagChangeRequestForReview['total'] > 0 && !empty($clientConfirmation)){
                  $action .= '<li class="d-none" id="tag-for-review-button"><button class="dropdown-item" type="button" id="tag-for-review">Tag For Review</button></li>';
                }

                if($salesProposalStatus == 'For Review' && $forInitialApproval['total'] > 0 && !empty($clientConfirmation)){
                  $action .= '<li class="d-none" id="tag-for-initial-approval-button"><button class="dropdown-item" type="button" id="tag-for-initial-approval">Tag For Initial Approval</button></li>';
                }

                if($salesProposalStatus == 'For Initial Approval' && $initialApproveSalesProposal['total'] > 0 && $initialApprovingOfficer == $contact_id && !empty($clientConfirmation)){
                  $action .= '<li class="d-none" id="sales-proposal-initial-approval-button"><button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-initial-approval-offcanvas" aria-controls="sales-proposal-initial-approval-offcanvas" id="sales-proposal-initial-approval">Tag As Approve</button></li>';
                }

                if(($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI') && $proceedSalesProposal['total'] > 0 && $finalApprovingOfficer == $contact_id && !empty($clientConfirmation)){
                  if($transactionType == 'COD' || $transactionType == 'Installment Sales' || ($transactionType == 'Bank Financing' && !empty($creditAdvice))){
                    $action .= '<li class="d-none" id="sales-proposal-final-approval-button">
                                  <button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-final-approval-offcanvas" aria-controls="sales-proposal-final-approval-offcanvas" id="sales-proposal-final-approval">Tag As Proceed</button>
                                </li>';
                  }
                }

                if((($salesProposalStatus == 'For Initial Approval' && $initialApprovingOfficer == $contact_id) || ($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI') && $finalApprovingOfficer == $contact_id) && $rejectSalesProposal['total'] > 0){
                    $action .= '<li class="d-none" id="sales-proposal-reject-button">
                                  <button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-reject-offcanvas" aria-controls="sales-proposal-reject-offcanvas" id="sales-proposal-reject">Reject Sales Proposal</button>
                                </li>';
                }

                if(($salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Review') && $cancelSalesProposal['total'] > 0){
                  $action .= '<li class="d-none" id="sales-proposal-cancel-button">
                                  <button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-cancel-offcanvas" aria-controls="sales-proposal-cancel-offcanvas" id="sales-proposal-cancel">Cancel Sales Proposal</button>
                                </li>';
                }

                if($salesProposalStatus == 'For Final Approval' && $forCISalesProposal['total'] > 0 && $transactionType != 'COD' && $transactionType != 'Bank Financing'){
                  $action .= '<li class="d-none" id="for-ci-sales-proposal-button">
                                  <button class="dropdown-item" type="button" id="for-ci-sales-proposal">Tag For CI</button>
                                </li>';
                }

                if($setToDraftSalesProposal['total'] > 0 && ($salesProposalStatus != 'Released' && $salesProposalStatus != 'Cancelled' && $salesProposalStatus != 'Rejected')){
                  $action .= '<li class="d-none" id="sales-proposal-set-to-draft-button">
                                  <button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-set-to-draft-offcanvas" aria-controls="sales-proposal-set-to-draft-offcanvas" id="sales-proposal-set-to-draft">Set To Draft</button>
                                </li>';
                }

                if(($salesProposalStatus != 'Rejected' && $salesProposalStatus != 'Cancelled') && !empty($ci_completion_date) && $tagCIAsComplete['total'] > 0 && empty($ci_recommendation_date)) {
                  $action .= '<li class="d-none" id="complete-ci-button">
                                  <button class="dropdown-item" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-ci-recommendation-offcanvas" aria-controls="sales-proposal-ci-recommendation-offcanvas" id="sales-proposal-ci-recommendation">Add CI Evaluation</button>
                                </li>';
                }

                $isReadyForRelease = $salesProposalStatus === 'Ready For Release';

                $isProcessStatus = in_array($salesProposalStatus, ['Proceed', 'On-Process']);

                $isUnitType = in_array($productType, ['Unit', 'Repair', 'PMS']);

                $isOtherType = in_array($productType, [
                    'Refinancing',
                    'Restructure',
                    'Brand New',
                    'Fuel',
                    'Rental',
                    'Parts'
                ]);

                $hasTag = ($tagSalesProposalForDR['total'] ?? 0) > 0;

                $hasCompleteMedia =
                    !empty($outgoingChecklist) &&
                    !empty($unitImage) &&
                    !empty($unitBack) &&
                    !empty($unitLeft) &&
                    !empty($unitRight) &&
                    !empty($unitInterior);

                // =============================
                // Final Condition
                // =============================

                $canShowButton =
                    $hasTag &&
                    (
                        // Case 1: Ready For Release + Unit/Repair + Complete Media
                        ($isReadyForRelease && $isUnitType && $hasCompleteMedia)

                        ||

                        // Case 2: Proceed/On-Process + Other Types
                        ($isProcessStatus && $isOtherType)
                    );

                // =============================
                // Render Button
                // =============================

                if ($canShowButton) {
                    $action .= '
                        <li class="d-none" id="for-dr-sales-proposal-button">
                            <button class="dropdown-item" type="button" id="for-dr-sales-proposal">
                                Tag For DR
                            </button>
                        </li>
                    ';
                }
                
                if($tagChangeRequestAsComplete['total'] > 0 && ($salesProposalStatus == 'Proceed' || $salesProposalStatus == 'On-Process' || $salesProposalStatus == 'Ready For Release' || $salesProposalStatus == 'For DR' || $salesProposalStatus == 'Released') && ($forRegistration == 'Yes' || $forTransfer == 'Yes' || $forChangeColor == 'Yes' || $forChangeBody == 'Yes' || $forChangeEngine == 'Yes') && $changeRequestStatus != 'Completed'){ 
                  $action .= '<li class="d-none" id="sales-proposal-change-request-button">
                                  <button class="dropdown-item" type="button" id="sales-proposal-change-request">Tag Change Request As Complete</button>
                                </li>';
                  
                }
                      
                if(!empty($action)){
                  echo '<div class="btn-group m-r-10">
                          <button type="button" class="btn btn-outline-secondary dropdown-toggle action-dropdown" data-bs-toggle="dropdown" aria-expanded="false">Action</button>
                          <ul class="dropdown-menu dropdown-menu-end">
                            '.$action.'
                          </ul>
                        </div>';
                }

                echo '<div class="previous me-2 d-none" id="print-button">
                        <button type="button" class="btn btn-outline-info me-1" id="print">Print</button>
                        <button type="button" class="btn btn-outline-info me-1" id="print2">Print w/o Computation</button>
                      </div>';
              ?>
              <div class="previous me-2">
                <a href="javascript:void(0);" id="previous-step" class="btn btn-secondary disabled">Back To Previous</a>
              </div>
              <div class="next">
                <a href="javascript:void(0);" id="next-step" class="btn btn-secondary mt-3 mt-md-0">Next Step</a>
              </div>
            </div>
            <?php
              if($salesProposalStatus != 'Draft'){
                echo '<div class="last">
                        <a href="javascript:void(0);" id="last-step" class="btn btn-secondary mt-3 mt-md-0">Last</a>
                      </div>';
              }
            ?>
          </div>
          <div id="bar" class="progress mb-3" style="height: 7px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%"></div>
          </div>
          <div class="tab-pane show active" id="v-basic-details">
            <form id="sales-proposal-form" method="post" action="#">
              <input type="hidden" id="sales_proposal_status" value="<?php echo $salesProposalStatus; ?>">
              <input type="hidden" id="sales_proposal_type" value="details">
              <input type="hidden" id="ci_report_count" value="<?php echo $ciExist; ?>">
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Sales Proposal Number :</label>
                    <label class="col-lg-8 col-form-label" id="sales_proposal_number">--</label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Client ID :</label>
                    <label class="col-lg-8 col-form-label" id="customer-id"> <?php echo $customerID; ?></label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Client Name :</label>
                    <label class="col-lg-8 col-form-label"> <?php echo strtoupper($customerName); ?></label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Address :</label>
                    <label class="col-lg-8 col-form-label"> <?php echo strtoupper($customerAddress); ?></label>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Sales Proposal Status :</label>
                    <div class="col-lg-8 mt-3">
                      <?php echo $salesProposalStatusBadge; ?>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Email :</label>
                    <label class="col-lg-8 col-form-label"> <?php echo strtoupper($customerEmail); ?></label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Mobile :</label>
                    <label class="col-lg-8 col-form-label"> <?php echo $customerMobile; ?></label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-4 col-form-label">Telephone :</label>
                    <label class="col-lg-8 col-form-label"> <?php echo $customerTelephone; ?></label>
                  </div>
                </div>
              </div>
              <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Renewal Tag : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="renewal_tag" id="renewal_tag">
                        <option value="">--</option>
                        <option value="New">New</option>
                        <option value="Renewal">Renewal</option>
                      </select>
                    </div>
                  </div>
              <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Application Source : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="application_source_id" id="application_source_id">
                        <option value="">--</option>
                        <?php echo $applicationSourceModel->generateApplicationSourceOptions(); ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Company : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="company_id" id="company_id">
                        <option value="">--</option>
                        <option value="1">Christian General Motors Inc.</option>
                        <!--<option value="2">NE Truck Builders</option>-->
                        <option value="3">FUSO Tarlac</option>
                        <option value="8">NE Fuel</option>
                    <option value="15">Omoda Jaecoo</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Product Type : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="product_type" id="product_type">
                        <option value="">--</option>
                        <optgroup label="Sales">
                          <option value="Unit">Unit</option>
                          <option value="Fuel">Fuel</option>
                          <option value="Rental">Rental</option>
                          <option value="Consignment">Consignment</option>
                          <option value="Brand New">Brand New</option>
                          <option value="Refinancing">Refinancing</option>
                          <option value="Restructure">Restructure</option>
                          <option value="Real Estate">Real Estate</option>
                        </optgroup>
                        <optgroup label="Aftersales">                          
                          <option value="PMS">PMS</option>
                          <option value="Parts">Parts</option>
                          <option value="Repair">Repair</option>
                        </optgroup>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Transaction Type : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="transaction_type" id="transaction_type">
                        <option value="">--</option>
                        <option value="COD">COD</option>
                        <option value="Installment Sales">Installment Sales</option>
                        <option value="Bank Financing">Bank Financing</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Financing Institution :</label>
                    <div class="col-lg-7">
                      <input type="text" class="form-control text-uppercase" id="financing_institution" name="financing_institution" maxlength="200" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Co-Maker :</label>
                    <div class="col-lg-7">
                    <select class="form-control select2" name="comaker_id" id="comaker_id">
                        <option value="">--</option>
                        <?php echo $customerModel->generateComakerOptions($customerID); ?>
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Additional Maker :</label>
                    <div class="col-lg-7">
                    <select class="form-control select2" name="additional_maker_id" id="additional_maker_id">
                        <option value="">--</option>
                        <?php echo $customerModel->generateComakerOptions($customerID); ?>
                    </select>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Additional Co-Maker 2 :</label>
                    <div class="col-lg-7">
                    <select class="form-control select2" name="comaker_id2" id="comaker_id2">
                        <option value="">--</option>
                        <?php echo $customerModel->generateComakerOptions($customerID); ?>
                    </select>
                    </div>
                </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Referred By :</label>
                    <div class="col-lg-7">
                      <input type="text" class="form-control text-uppercase" id="referred_by" name="referred_by" maxlength="100" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Commission Amount : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <input type="text" class="form-control currency" id="commission_amount" name="commission_amount">
                    </div>
                  </div>                  
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Estimated Date of Release : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <div class="input-group date">
                        <input type="text" class="form-control regular-datepicker" id="release_date" name="release_date" autocomplete="off">
                        <span class="input-group-text">
                          <i class="feather icon-calendar"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Start Date : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <div class="input-group date">
                        <input type="text" class="form-control regular-datepicker" id="start_date" name="start_date" autocomplete="off">
                        <span class="input-group-text">
                          <i class="feather icon-calendar"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Term : <span class="text-danger">*</span></label>
                    <div class="col-lg-3">
                      <input type="number" class="form-control" id="term_length" name="term_length" step="1" value="1" min="1">
                    </div>
                    <div class="col-lg-4">
                      <select class="form-control select2" name="term_type" id="term_type">
                        <option value="">--</option>
                        <option value="Days">Days</option>
                        <option value="Months">Months</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Number of Payments : <span class="text-danger">*</span></label>
                    <div class="col-lg-3">
                      <input type="text" class="form-control text-uppercase" id="number_of_payments" name="number_of_payments" autocomplete="off" readonly>
                    </div>
                    <div class="col-lg-4">
                      <select class="form-control select2" name="payment_frequency" id="payment_frequency">
                        <option value="">--</option>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">First Due Date : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <input type="text" class="form-control text-uppercase" id="first_due_date" name="first_due_date" readonly>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Initial Approving Officer : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="initial_approving_officer" id="initial_approving_officer">
                        <option value="">--</option>
                        <?php echo $approvingOfficerModel->generateApprovingOfficerOptions('Initial'); ?>
                      </select>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-5 col-form-label">Final Approving Officer : <span class="text-danger">*</span></label>
                    <div class="col-lg-7">
                      <select class="form-control select2" name="final_approving_officer" id="final_approving_officer">
                        <option value="">--</option>
                        <?php echo $approvingOfficerModel->generateApprovingOfficerOptions('Final'); ?>
                      </select>
                    </div>
                  </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Remarks :</label>
                <div class="col-lg-7">
                  <textarea class="form-control" id="remarks" name="remarks" maxlength="500"></textarea>
                </div>
              </div>
            </form>
          </div>

          <div class="tab-pane" id="v-unit-details">
            <form id="sales-proposal-unit-details-form" method="post" action="#">
            <div class="row">
              <div class="col-lg-6">
                <input type="hidden" id="product_category">
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Stock : <span class="text-danger">*</span></label>
                  <div class="col-lg-7">
                    <select class="form-control select2" name="product_id" id="product_id">
                      <option value="">--</option>
                      <?php 
                        if($salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review' || $salesProposalStatus == 'For Initial Approval'){
                          echo $productModel->generateForSaleProductOptions(); 
                        }
                        else if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'Proceed' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'On-Process' || $salesProposalStatus == 'For DR' || $salesProposalStatus == 'Read For Release'){
                          echo $productModel->generateWithApplicationProductOptions(); 
                        }
                        else{
                          echo $productModel->generateAllProductOptions(); 
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Engine Number :</label>
                  <label class="col-lg-7 col-form-label" id="product_engine_number"></label>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Chassis Number :</label>
                  <label class="col-lg-7 col-form-label" id="product_chassis_number"></label>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Plate Number :</label>
                  <label class="col-lg-7 col-form-label" id="product_plate_number"></label>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">For Registration? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7 mt-2">
                    <select class="form-control select2" name="for_registration" id="for_registration">
                      <option value="">--</option>
                      <option value="Yes" selected>Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">With CR? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7">
                    <select class="form-control select2" name="with_cr" id="with_cr">
                      <option value="">--</option>
                      <option value="Yes" selected>Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">For Transfer? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7">
                    <select class="form-control select2" name="for_transfer" id="for_transfer">
                      <option value="">--</option>
                      <option value="Yes" selected>Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">For Change Color? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7">
                    <select class="form-control select2" name="for_change_color" id="for_change_color">
                      <option value="">--</option>
                      <option value="Yes" selected>Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Old Color :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="old_color" autocomplete="off" readonly>
                  </div>
                </div>
              </div>
              <div class="col-lg-6">
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">For Change Body? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7">
                    <select class="form-control select2" name="for_change_body" id="for_change_body">
                      <option value="">--</option>
                      <option value="Yes" selected>Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Old Body :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="old_body" autocomplete="off" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">New Body :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="new_body" name="new_body" maxlength="100" autocomplete="off">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">For Change Engine? : <span class="text-danger">*</span></label>
                  <div class="col-lg-7 mt-2">
                    <select class="form-control select2" name="for_change_engine" id="for_change_engine">
                      <option value="">--</option>
                      <option value="Yes">Yes</option>
                      <option value="No">No</option>
                    </select>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Old Engine :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="old_engine" autocomplete="off" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">New Engine :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="new_engine" name="new_engine" maxlength="100" autocomplete="off" readonly>
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">Final Name On OR/CR :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="final_orcr_name" name="final_orcr_name" maxlength="500" autocomplete="off">
                  </div>
                </div>
                <div class="form-group row">
                  <label class="col-lg-5 col-form-label">New Color :</label>
                  <div class="col-lg-7">
                    <input type="text" class="form-control text-uppercase" id="new_color" name="new_color" maxlength="100" autocomplete="off">
                  </div>
                </div>
              </div>
            </div>
            </form>
          </div>

          <div class="tab-pane" id="v-fuel-details">
            <form id="sales-proposal-fuel-details-form" method="post" action="#">
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Diesel Fuel Quantity : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <div class="input-group">
                        <input type="text" class="form-control currency" id="diesel_fuel_quantity" name="diesel_fuel_quantity">
                        <span class="input-group-text">lt</span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Diesel Price/Liter : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control currency" id="diesel_price_per_liter" name="diesel_price_per_liter">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Sub-Total :</label>
                    <label class="col-lg-6 col-form-label" id="diesel_total">--</label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Regular Fuel Quantity : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <div class="input-group">
                        <input type="text" class="form-control currency" id="regular_fuel_quantity" name="regular_fuel_quantity">
                        <span class="input-group-text">lt</span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Regular Price/Liter : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control currency" id="regular_price_per_liter" name="regular_price_per_liter">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Sub-Total :</label>
                    <label class="col-lg-6 col-form-label" id="regular_total">--</label>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Premium Fuel Quantity : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <div class="input-group">
                        <input type="text" class="form-control currency" id="premium_fuel_quantity" name="premium_fuel_quantity">
                        <span class="input-group-text">lt</span>
                      </div>
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Premium Price/Liter : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control currency" id="premium_price_per_liter" name="premium_price_per_liter">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Sub-Total :</label>
                    <label class="col-lg-6 col-form-label" id="premium_total">--</label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Total :</label>
                    <label class="col-lg-6 col-form-label" id="fuel_total">--</label>
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="tab-pane" id="v-refinancing-details">
            <form id="sales-proposal-refinancing-details-form" method="post" action="#">
              <div class="row">
                <div class="col-lg-6">
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Stock Number :</label>
                    <label class="col-lg-6 col-form-label" id="ref_stock_no">--</label>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Engine Number : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control text-uppercase" id="ref_engine_no" name="ref_engine_no" maxlength="100" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Chassis Number : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control text-uppercase" id="ref_chassis_no" name="ref_chassis_no" maxlength="100" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">Plate Number : <span class="text-danger">*</span></label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control text-uppercase" id="ref_plate_no" name="ref_plate_no" maxlength="100" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">OR/CR Number : </label>
                    <div class="col-lg-6">
                      <input type="text" class="form-control" id="orcr_no" name="orcr_no" maxlength="200" autocomplete="off">
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-6 col-form-label">OR/CR Date : </label>
                    <div class="col-lg-6">
                      <div class="input-group date">
                        <input type="text" class="form-control regular-datepicker" id="orcr_date" name="orcr_date" autocomplete="off">
                        <span class="input-group-text">
                          <i class="feather icon-calendar"></i>
                        </span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group row">
                      <label class="col-lg-7 col-form-label">OR/CR Expiry Date : </label>
                      <div class="col-lg-5">
                        <div class="input-group date">
                          <input type="text" class="form-control regular-datepicker" id="orcr_expiry_date" name="orcr_expiry_date" autocomplete="off">
                          <span class="input-group-text">
                            <i class="feather icon-calendar"></i>
                          </span>
                        </div>
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-lg-7 col-form-label">Received From : </label>
                      <div class="col-lg-5">
                        <input type="text" class="form-control" id="received_from" name="received_from" maxlength="500" autocomplete="off">
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-lg-7 col-form-label">Received From Address : </label>
                      <div class="col-lg-5">
                        <input type="text" class="form-control" id="received_from_address" name="received_from_address" maxlength="1000" autocomplete="off">
                      </div>
                  </div>
                  <div class="form-group row">
                      <label class="col-lg-7 col-form-label">Received From ID Type : </label>
                      <div class="col-lg-5">
                        <select class="form-control select2" name="received_from_id_type" id="received_from_id_type">
                            <option value="">--</option>
                            <?php echo $idTypeModel->generateIDTypeOptions(); ?>
                        </select>
                      </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-7 col-form-label">Received From ID Number : </label>
                    <div class="col-lg-5">
                      <input type="text" class="form-control" id="received_from_id_number" name="received_from_id_number" maxlength="200" autocomplete="off">
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-2 col-form-label">Unit Description : </label>
                <div class="col-lg-10">
                  <textarea class="form-control" id="unit_description" name="unit_description" maxlength="1000" rows="3"></textarea>
                </div>
              </div>
            </form>
          </div>

          <div class="tab-pane" id="v-pms-details">
            <form id="sales-proposal-pms-details-form" method="post" action="#">
               <div class="row">

                <!-- 1. SELECTION SECTION -->
                <div class="col-lg-12">
                  <h6 class="text-primary font-weight-bold mb-3">1. Selection</h6>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">PMS Product :</label>
                    <div class="col-lg-9">
                      <select class="form-control select2" name="pms_product_id" id="pms_product_id">
                        <option value="">--</option>
                        <?php echo $productModel->generateAllProductOptions(); ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">PMS Catalog : <span class="text-danger">*</span></label>
                    <div class="col-lg-9">
                      <select class="form-control select2" name="pms_catalog_id" id="pms_catalog_id">
                        <option value="">--</option>
                        <?php echo $pmsCatalogModel->generatePMSCatalogOptions(); ?>
                      </select>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">PMS Matrix : <span class="text-danger">*</span></label>
                    <div class="col-lg-9">
                      <select class="form-control select2" multiple="multiple" name="pms_matrix_id" id="pms_matrix_id"></select>
                    </div>
                  </div>
                </div>

                <!-- SEPARATOR -->
                <div class="col-lg-12"><hr class="my-4"></div>

                <!-- 2. PARTS & LABOR SECTION -->
                <div class="col-lg-12">
                  <h6 class="text-primary font-weight-bold mb-3">2. Parts & Labor</h6>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Total PMS Parts Cost :</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency bg-light" id="total_parts_cost" name="total_parts_cost" readonly>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">PMS Labor :</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency bg-light" id="labor_cost" name="labor_cost" readonly>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Add-on PMS Labor Hours :</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency" id="add_on_labor_rate" name="add_on_labor_rate">
                      <input type="hidden" id="labor_rate">
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label font-weight-bold">PMS Labor Total :</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency bg-light font-weight-bold" id="pms_labor_total" name="pms_labor_total" readonly>
                    </div>
                  </div>
                </div>

                <!-- SEPARATOR -->
                <div class="col-lg-12"><hr class="my-4"></div>

                <!-- 3. CONSUMABLES SECTION -->
                <div class="col-lg-12">
                  <h6 class="text-primary font-weight-bold mb-3">3. Consumables</h6>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">PMS Consumable :</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency bg-light" id="consumable_total" name="consumable_total" readonly>
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label">Add-on PMS Consumable Unit:</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency" id="add_on_consumables_rate" name="add_on_consumables_rate">
                      <input type="hidden" id="consumable_rate">
                    </div>
                  </div>
                </div>

                <div class="col-lg-12">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label font-weight-bold">PMS Consumable Total:</label>
                    <div class="col-lg-9">
                      <input type="text" class="form-control currency bg-light font-weight-bold" id="pms_consumable_total" name="pms_consumable_total" readonly>
                    </div>
                  </div>
                </div>

              </div>
            </form>
          </div>

          <div class="tab-pane" id="v-parts-requested">
            <div class="table-responsive">
              <table id="sales-proposal-pms-parts-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Part</th>
                    <th>QTY.</th>
                    <th>Price</th>
                    <th>Total Price</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-job-order">
            <div class="table-responsive">
              <table id="sales-proposal-job-order-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Job Order</th>
                    <th>Amount Charge</th>
                    <th>Progress</th>
                    <th>Approval Document</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-pricing-computation">
            <form id="sales-proposal-pricing-computation-form" method="post" action="#">
              <?php
                if($viewSalesProposalProductCost['total'] > 0){
                  echo '<div class="form-group row">
                        <label class="col-lg-6 col-form-label">Product Cost :</label>
                        <div class="col-lg-6">
                          <label class="col-form-label" id="product_cost_label"></label>
                        </div>
                      </div>';
                }
              ?>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Product Best Price :</label>
                <div class="col-lg-6">
                  <label class="col-form-label" id="product_best_price_label">0.00 Php</label>
                </div>
              </div>
              <div class="row">
            <div class="col-lg-6">
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Deliver Price (AS/IS) : <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="delivery_price" name="delivery_price">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Add-On : <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="add_on_charge" name="add_on_charge">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Nominal Discount : <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="nominal_discount" name="nominal_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Total Delivery Price : <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="total_delivery_price" name="total_delivery_price" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Interest Rate : <span class="text-danger">*</span></label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="interest_rate" name="interest_rate">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Cost of Accessories :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="cost_of_accessories" name="cost_of_accessories">
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Reconditioning Cost :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="reconditioning_cost" name="reconditioning_cost">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Sub-Total :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="subtotal" name="subtotal" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Downpayment :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="downpayment" name="downpayment">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Outstanding Balance :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="outstanding_balance" name="outstanding_balance" readonly>
                </div>
              </div>
              <div class="form-group row d-none">
                <label class="col-lg-6 col-form-label">Amount Financed :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="amount_financed" name="amount_financed" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">PN Amount :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="pn_amount" name="pn_amount" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-6 col-form-label">Repayment Amount :</label>
                <div class="col-lg-6">
                  <input type="text" class="form-control currency" id="repayment_amount" name="repayment_amount" readonly>
                </div>
              </div>
            </div>
          </div>
            </form>
          </div>

          <div class="tab-pane" id="v-other-charges">
            <form id="sales-proposal-other-charges-form" method="post" action="#">
            <div class="row">
            <div class="col-lg-6">
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Insurance Coverage :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="insurance_coverage" name="insurance_coverage">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Insurance Premium :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="insurance_premium" name="insurance_premium" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Insurance Premium Discount :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="insurance_premium_discount" name="insurance_premium_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Insurance Premium Sub-Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="insurance_premium_subtotal" name="insurance_premium_subtotal" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Handling Fee :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="handling_fee" name="handling_fee" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Handling Fee Discount :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="handling_fee_discount" name="handling_fee_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Handling Fee Sub-Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="handling_fee_subtotal" name="handling_fee_subtotal" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transfer Fee :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transfer_fee" name="transfer_fee" value="12000" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transfer Fee Discount :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transfer_fee_discount" name="transfer_fee_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transfer Fee Sub-Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transfer_fee_subtotal" name="transfer_fee_subtotal" readonly>
                </div>
              </div>
            </div>
            <div class="col-lg-6">
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Registration Fee :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="registration_fee" name="registration_fee">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Doc. Stamp Tax :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="doc_stamp_tax" name="doc_stamp_tax" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Doc. Stamp Tax Discount :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="doc_stamp_tax_discount" name="doc_stamp_tax_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Doc. Stamp Tax Sub-Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="doc_stamp_tax_subtotal" name="doc_stamp_tax_subtotal" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transaction Fee :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transaction_fee" name="transaction_fee" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transaction Fee Discount :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transaction_fee_discount" name="transaction_fee_discount">
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Transaction Fee Sub-Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="transaction_fee_subtotal" name="transaction_fee_subtotal" readonly>
                </div>
              </div>
              <div class="form-group row">
                <label class="col-lg-5 col-form-label">Total :</label>
                <div class="col-lg-7">
                  <input type="text" class="form-control currency" id="total_other_charges" name="total_other_charges" readonly>
                </div>
              </div>
            </div>
          </div>
            </form>
          </div>

          <div class="tab-pane" id="v-renewal-amount">
            <form id="sales-proposal-renewal-amount-form" method="post" action="#">
              <div class="row">
              <div class="col-lg-12">
                <table class="table table-borderless table-xl">
                  <thead>
                    <tr class="text-center">
                      <th></th>
                      <th>2nd Year</th>
                      <th>3rd Year</th>
                      <th>4th Year</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td></td>
                      <td style="horizontal-align: center !important">
                      <div class="form-check form-switch mb-2 text-center">
                          <input type="checkbox" class="form-check-input input-primary" id="compute_second_year">
                        </div>
                      </td>
                      <td style="horizontal-align: center !important">
                        <div class="form-check form-switch mb-2 text-center">
                          <input type="checkbox" class="form-check-input input-primary" id="compute_third_year">
                        </div>
                      </td>
                      <td style="horizontal-align: center !important">
                        <div class="form-check form-switch mb-2 text-center">
                          <input type="checkbox" class="form-check-input input-primary" id="compute_fourth_year">
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>Registration</td>
                      <td><input type="text" class="form-control currency" id="registration_second_year" name="registration_second_year"></td>
                      <td><input type="text" class="form-control currency" id="registration_third_year" name="registration_third_year"></td>
                      <td><input type="text" class="form-control currency" id="registration_fourth_year" name="registration_fourth_year"></td>
                    </tr>
                    <tr>
                      <td>Ins. Coverage</td>
                      <td><input type="text" class="form-control currency" id="insurance_coverage_second_year" name="insurance_coverage_second_year" readonly></td>
                      <td><input type="text" class="form-control currency" id="insurance_coverage_third_year" name="insurance_coverage_third_year" readonly></td>
                      <td><input type="text" class="form-control currency" id="insurance_coverage_fourth_year" name="insurance_coverage_fourth_year" readonly></td>
                    </tr>
                    <tr>
                      <td>Ins. Premium</td>
                      <td><input type="text" class="form-control currency" id="insurance_premium_second_year" name="insurance_premium_second_year" readonly></td>
                      <td><input type="text" class="form-control currency" id="insurance_premium_third_year" name="insurance_premium_third_year" readonly></td>
                      <td><input type="text" class="form-control currency" id="insurance_premium_fourth_year" name="insurance_premium_fourth_year" readonly></td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
            </form>
          </div>

          <div class="tab-pane" id="v-amount-of-deposit">
            <div class="table-responsive">
              <table id="sales-proposal-deposit-amount-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Reference No.</th>
                    <th>Amount</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-additional-job-order">
            <div class="table-responsive">
              <table id="sales-proposal-additional-job-order-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Job Order Number</th>
                    <th>Job Order Date</th>
                    <th>Particulars</th>
                    <th>Amount Charge</th>
                    <th>Progress</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-confirmations">
            <div class="row">
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Client Confirmation </h5>
                        <?php
                          if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review'){
                            echo '<button class="btn btn-success me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-client-confirmation-offcanvas" aria-controls="sales-proposal-client-confirmation-offcanvas" id="sales-proposal-client-confirmation">Upload</button>';
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Client Confirmation Image" id="client-confirmation-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">No Deposit Approval</h5>
                        <?php
                          if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review'){
                            echo '<button class="btn btn-success me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-no-deposit-offcanvas" aria-controls="sales-proposal-no-deposit-offcanvas" id="sales-proposal-no-deposit">Upload</button>';
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="No Deposit Approval" id="no-deposit-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Comaker Confirmation </h5>
                        <?php
                          if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review'){
                            echo '<button class="btn btn-success me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-comaker-confirmation-offcanvas" aria-controls="sales-proposal-comaker-confirmation-offcanvas" id="sales-proposal-comaker-confirmation">Upload</button>';
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Comaker Confirmation Image" id="comaker-confirmation-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">New Engine Stencil </h5>
                        <?php
                          if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review'){
                            echo '<button class="btn btn-info me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-new-engine-stencil-offcanvas" aria-controls="sales-proposal-new-engine-stencil-offcanvas" id="sales-proposal-new-engine-stencil">Upload</button>';
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Engine Stencil Image" id="new-engine-stencil-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Credit Advice / Purchase Order</h5>
                        <?php
                          if($salesProposalStatus == 'For Final Approval' || $salesProposalStatus == 'For CI' || $salesProposalStatus == 'For Initial Approval' || $salesProposalStatus == 'Draft' || $salesProposalStatus == 'For Review' || $salesProposalStatus == 'For DR'){
                            if($transactionType == 'Bank Financing' && $uploadCreditAdvice['total'] > 0){
                              echo '<button class="btn btn-warning me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-credit-advice-offcanvas" aria-controls="sales-proposal-credit-advice-offcanvas" id="sales-proposal-credit-advice">Upload</button>';
                            }
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Credit Advice Image" id="credit-advice-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Quality Control Form </h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Quality Control Form Image" id="quality-control-form-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Outgoing Checklist Form </h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Outgoing Checklist Image" id="outgoing-checklist-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Additional Job Order Confirmation</h5>
                        <?php
                          if($salesProposalStatus != 'For DR' && $additionalJobOrderCount['total'] > 0){
                            echo '<button class="btn btn-warning me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-job-order-confirmation-offcanvas" aria-controls="sales-proposal-job-order-confirmation-offcanvas" id="sales-proposal-job-order-confirmation">Upload</button>';
                          }
                        ?>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Image" id="additional-job-order-confirmation-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Unit (Front)</h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Front" id="unit-image" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Unit (Back)</h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Back" id="unit-back" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Unit (Left Side)</h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Left" id="unit-left" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Unit (Right Side)</h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Right" id="unit-right" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-6">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0">
                        <h5 class="mb-0">Unit (Interior)</h5>
                      </li>
                      <li class="list-group-item px-0">
                        <div class="row align-items-center mb-3">
                          <div class="col-sm-12 mb-sm-0">
                            <img src="<?php echo DEFAULT_PLACEHOLDER_IMAGE; ?>" alt="Unit Interior" id="unit-interior" class="img-fluid rounded">
                          </div>                      
                        </div>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-xl-12">
                <div class="card">
                  <div class="card-body py-2">
                    <ul class="list-group list-group-flush">
                      <li class="list-group-item px-0 d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Other Documents</h5>
                        <?php
                          if($salesProposalStatus != 'Rejected' && $salesProposalStatus != 'Cancelled' && $salesProposalStatus != 'Released'){
                            echo '<button class="btn btn-warning me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sales-proposal-other-document-offcanvas" aria-controls="sales-proposal-other-document-offcanvas" id="sales-proposal-other-document">Other Document</button>';
                          }
                        ?>                                                
                        </li>
                        <li class="list-group-item px-0">
                          <div class="row">
                            <div class="col-xl-12">
                              <div class="table-responsive">
                                <table id="sales-proposal-other-documents-table" class="table table-hover nowrap w-100">
                                  <thead>
                                    <tr>
                                      <th>Document</th>
                                      <th>Upload Date</th>
                                      <th>Actions</th>
                                    </tr>
                                  </thead>
                                  <tbody></tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                          <div class="row align-items-center mb-3 d-none">
                            <div class="col-sm-12 mb-sm-0">
                              <embed id="other-document-file" width="100%" height="600" type="application/pdf" />
                            </div>                      
                          </div>
                        </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="v-remarks">
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Initial Approval Remarks :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="initial_approval_remarks_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Final Approval Remarks :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="final_approval_remarks_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Credit Investigation Evaluation :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="ci_recommendation_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Installment Sales Approval Remarks :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="installment_sales_approval_remarks_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Release Remarks :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="release_remarks_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Rejection Reason :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="rejection_reason_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Cancellation Reason :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="cancellation_reason_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Set To Draft Reason :</label>
              <div class="col-lg-7">
                <label class="col-form-label" id="set_to_draft_reason_label"></label>
              </div>
            </div>
            <div class="form-group row">
              <label class="col-lg-5 col-form-label">Set To Draft File :</label>
              <div class="col-lg-7">
                <embed id="draft-file" width="100%" height="600" type="application/pdf" />
              </div>
            </div>
          </div>

          <div class="tab-pane" id="v-set-to-draft-files">
            <div class="form-group row">
              <div class="col-lg-12">
                <div class="table-responsive">
                  <table id="sales-proposal-draft-file-table" class="table table-hover nowrap w-100">
                    <thead>
                      <tr>
                        <th>Reason</th>
                        <th>File</th>
                        <th>Date</th>
                      </tr>
                    </thead>
                    <tbody></tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane" id="v-ci-report">
            <div class="table-responsive">
              <table id="sales-proposal-ci-report-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Appraiser</th>
                    <th>Investigator</th>
                    <th>Status</th>
                    <th>Date Started</th>
                    <th>Date Completed</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-parts-issued">
            <div class="table-responsive">
              <table id="sales-proposal-parts-issued-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Issuance No.</th>
                    <th>Part</th>
                    <th>QTY.</th>
                    <th>Requested By</th>
                    <th>Released Date</th>
                    <th>Status</th>
                    <th>Total Price</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-approval-condition">
            <div class="table-responsive">
              <table id="sales-proposal-approval-condition-table" class="table table-hover nowrap w-100">
                <thead>
                  <tr>
                    <th>Condition</th>
                    <th>Condition Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody></tbody>
              </table>
            </div>
          </div>

          <div class="tab-pane" id="v-summary">
            <?php include_once('_sales_proposal_summary_print.php'); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php
    echo '<div class="row"><div class="col-lg-12">
            <div class="card">
              <div class="card-header">
                <div class="row align-items-center">
                  <div class="col-sm-6">
                    <h5>Log Notes</h5>
                  </div>
                </div>
              </div>
              <div class="log-notes-scroll" style="max-height: 450px; position: relative;">
                <div class="card-body p-b-0">
                  '. $userModel->generateLogNotes('sales_proposal', $salesProposalID) .'
                </div>
              </div>
            </div>
          </div>
          </div>';
  ?>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-job-order-offcanvas" aria-labelledby="sales-proposal-job-order-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-job-order-offcanvas-label" style="margin-bottom:-0.5rem">Job Order</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-job-order-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12">
                <label class="form-label">Job Order <span class="text-danger">*</span></label>
                <input type="hidden" id="sales_proposal_job_order_id" name="sales_proposal_job_order_id">
                <input type="hidden" id="job_order_type" name="job_order_type">
                <input type="text" class="form-control text-uppercase" id="job_order" name="job_order" maxlength="500" autocomplete="off">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label" for="job_order_cost">Amount Charge <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="job_order_cost" name="job_order_cost" min="0" step="0.01">
              </div>
            </div>
            <div class="form-group row" >
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Approval Document</label>
                <input type="file" class="form-control" id="approval_document" name="approval_document">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-job-order" form="sales-proposal-job-order-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-pms-parts-offcanvas" aria-labelledby="sales-proposal-pms-parts-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-pms-parts-offcanvas-label" style="margin-bottom:-0.5rem">Add Requested Parts</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-pms-parts-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12">
                <label class="form-label">Parts <span class="text-danger">*</span></label>
                <select class="form-control offcanvas-select2" name="part_id" id="part_id">
                  <option value="">--</option>
                  <?php echo $partsModel->generateFusoPartsOptions(); ?>
                </select>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label" for="required_quantity">Required Quantity <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="required_quantity" name="required_quantity" min="0" step="0.01">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-pms-parts" form="sales-proposal-pms-parts-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-alternate-pms-parts-offcanvas" aria-labelledby="sales-proposal-alternate-pms-parts-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-alternate-pms-parts-offcanvas-label" style="margin-bottom:-0.5rem">Choose Alternate Parts</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-alternate-pms-parts-form" method="post" action="#">
            <div class="form-group row">
              <input type="hidden" id="sales_proposal_requested_parts_id" name="sales_proposal_requested_parts_id">
              <div class="col-lg-12">
                <label class="form-label">Alternate Parts <span class="text-danger">*</span></label>
                <select class="form-control offcanvas-select2" name="alternate_part_id" id="alternate_part_id">
                  <option value="">--</option>
                </select>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-alternate-pms-parts" form="sales-proposal-alternate-pms-parts-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-deposit-amount-offcanvas" aria-labelledby="sales-proposal-deposit-amount-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-deposit-amount-offcanvas-label" style="margin-bottom:-0.5rem">Amount of Deposit</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body">
    <div class="row">
      <div class="col-lg-12">
        <form id="sales-proposal-deposit-amount-form" method="post" action="#">
          <div class="form-group row">
            <div class="col-lg-12 mt-3 mt-lg-0">
              <label class="form-label">Deposit Date <span class="text-danger">*</span></label>
              <input type="hidden" id="sales_proposal_deposit_amount_id" name="sales_proposal_deposit_amount_id">
              <div class="input-group date">
                <input type="text" class="form-control regular-datepicker" id="deposit_date" name="deposit_date" autocomplete="off">
                <span class="input-group-text">
                  <i class="feather icon-calendar"></i>
                </span>
              </div>
            </div>
          </div>
          <div class="form-group row">
            <div class="col-lg-12">
              <label class="form-label">Reference Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control text-uppercase" id="reference_number" name="reference_number" maxlength="100" autocomplete="off">
            </div>
          </div>
          <div class="form-group row">
            <div class="col-lg-12 mt-3 mt-lg-0">
              <label class="form-label" for="deposit_amount">Deposit Amount <span class="text-danger">*</span></label>
              <input type="number" class="form-control" id="deposit_amount" name="deposit_amount" min="0" step="0.01">
            </div>
          </div>
        </form>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-12">
        <button type="submit" class="btn btn-primary" id="submit-sales-proposal-deposit-amount" form="sales-proposal-deposit-amount-form">Submit</button>
        <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-additional-job-order-offcanvas" aria-labelledby="sales-proposal-additional-job-order-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-additional-job-order-offcanvas-label" style="margin-bottom:-0.5rem">Additional Job Order</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-additional-job-order-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12">
                <label class="form-label">Job Order Number <span class="text-danger">*</span></label>
                <input type="hidden" id="sales_proposal_additional_job_order_id" name="sales_proposal_additional_job_order_id">
                <input type="text" class="form-control text-uppercase" id="job_order_number" name="job_order_number" maxlength="500" autocomplete="off">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Job Order Date <span class="text-danger">*</span></label>
                <div class="input-group date">
                  <input type="text" class="form-control regular-datepicker" id="job_order_date" name="job_order_date" autocomplete="off">
                  <span class="input-group-text">
                    <i class="feather icon-calendar"></i>
                  </span>
                </div>
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Particulars <span class="text-danger">*</span></label>
                <input type="text" class="form-control text-uppercase" id="particulars" name="particulars" maxlength="1000" autocomplete="off">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label" for="additional_job_order_cost">Amount Charge <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="additional_job_order_cost" name="additional_job_order_cost" min="0" step="0.01">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-additional-job-order" form="sales-proposal-additional-job-order-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-client-confirmation-offcanvas" aria-labelledby="sales-proposal-client-confirmation-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-client-confirmation-offcanvas-label" style="margin-bottom:-0.5rem">Client Confirmation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-client-confirmation-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Client Confirmation Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="client_confirmation_image" name="client_confirmation_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-client-confirmation" form="sales-proposal-client-confirmation-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-no-deposit-offcanvas" aria-labelledby="sales-proposal-no-deposit-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-no-deposit-offcanvas-label" style="margin-bottom:-0.5rem">Client Confirmation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-no-deposit-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">No Deposit Approval <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="no_deposit_image" name="no_deposit_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-no-deposit" form="sales-proposal-no-deposit-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-comaker-confirmation-offcanvas" aria-labelledby="sales-proposal-client-confirmation-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-comaker-confirmation-offcanvas-label" style="margin-bottom:-0.5rem">Co-maker Confirmation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-comaker-confirmation-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Comaker Confirmation Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="comaker_confirmation_image" name="comaker_confirmation_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-comaker-confirmation" form="sales-proposal-comaker-confirmation-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-job-order-confirmation-offcanvas" aria-labelledby="sales-proposal-job-order-confirmation-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-job-order-confirmation-offcanvas-label" style="margin-bottom:-0.5rem">Additional Job Order Confirmation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-job-order-confirmation-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Additional Job Order Confirmation Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="additional_job_order_confirmation_image" name="additional_job_order_confirmation_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
        <button type="submit" class="btn btn-primary" id="submit-sales-proposal-additional-job-order-confirmation" form="sales-proposal-job-order-confirmation-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-other-document-offcanvas" aria-labelledby="sales-proposal-other-document-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-other-document-offcanvas-label" style="margin-bottom:-0.5rem">Other Document</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-other-document-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Document Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control text-uppercase" id="document_name" name="document_name" maxlength="100" autocomplete="off">
              </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Other Document</label>
                <input type="file" class="form-control" id="other_document_file" name="other_document_file">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-other-document-form" form="sales-proposal-other-document-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-new-engine-stencil-offcanvas" aria-labelledby="sales-proposal-engine-stencil-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-engine-stencil-offcanvas-label" style="margin-bottom:-0.5rem">Client Confirmation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-engine-stencil-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">New Engine Stencil Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="new_engine_stencil_image" name="new_engine_stencil_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-engine-stencil" form="sales-proposal-engine-stencil-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-credit-advice-offcanvas" aria-labelledby="sales-proposal-credit-advice-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-credit-advice-offcanvas-label" style="margin-bottom:-0.5rem">Credit Advice</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-credit-advice-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Client Confirmation Image <span class="text-danger">*</span></label>
                <input type="file" class="form-control" id="credit_advice_image" name="credit_advice_image">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-credit-advice" form="sales-proposal-credit-advice-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-initial-approval-offcanvas" aria-labelledby="sales-proposal-initial-approval-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-initial-approval-offcanvas-label" style="margin-bottom:-0.5rem">Initial Approve Sales Proposal</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-initial-approval-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Approval Remarks <span class="text-danger">*</span></label>
                <textarea class="form-control" id="initial_approval_remarks" name="initial_approval_remarks" maxlength="500"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
      <div class="col-lg-12">
        <button type="submit" class="btn btn-primary" id="submit-sales-proposal-initial-approval" form="sales-proposal-initial-approval-form">Submit</button>
        <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-reject-offcanvas" aria-labelledby="sales-proposal-reject-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-reject-offcanvas-label" style="margin-bottom:-0.5rem">Reject Sales Proposal</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-reject-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Rejection Reason <span class="text-danger">*</span></label>
                <textarea class="form-control" id="rejection_reason" name="rejection_reason" maxlength="500"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-reject" form="sales-proposal-reject-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
  <div>
    <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-cancel-offcanvas" aria-labelledby="sales-proposal-cancel-offcanvas-label">
      <div class="offcanvas-header">
        <h2 id="sales-proposal-cancel-offcanvas-label" style="margin-bottom:-0.5rem">Cancel Sales Proposal</h2>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
      </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-cancel-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Cancellation Reason <span class="text-danger">*</span></label>
                <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" maxlength="500"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-cancel" form="sales-proposal-cancel-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-set-to-draft-offcanvas" aria-labelledby="sales-proposal-set-to-draft-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-set-to-draft-offcanvas-label" style="margin-bottom:-0.5rem">Set Sales Proposal To Draft</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-set-to-draft-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Set To Draft Reason <span class="text-danger">*</span></label>
                <textarea class="form-control" id="set_to_draft_reason" name="set_to_draft_reason" maxlength="500"></textarea>
              </div>
            </div>
            <?php
              $draft_hidden = ($salesProposalStatus == 'Draft' || $salesProposalStatus == 'Cancelled' || $salesProposalStatus == 'Rejected' || $salesProposalStatus == 'Released' || $salesProposalStatus == 'For Review' || $salesProposalStatus == 'For Initial Approval') ? 'd-none': '';
            ?>
            <div class="form-group row <?php echo $draft_hidden; ?>">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Set To Draft File</label>
                <input type="file" class="form-control" id="set_to_draft_file" name="set_to_draft_file">
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-set-to-draft" form="sales-proposal-set-to-draft-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-ci-recommendation-offcanvas" aria-labelledby="sales-proposal-ci-recommendation-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-ci-recommendation-offcanvas-label" style="margin-bottom:-0.5rem">CI Evaluation</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-ci-recommendation-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">CI Evaluation <span class="text-danger">*</span></label>
                <textarea class="form-control" id="ci_verification" rows="10" name="ci_verification" maxlength="1000"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-ci-recommendation" form="sales-proposal-ci-recommendation-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-condition-offcanvas" aria-labelledby="sales-proposal-condition-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-condition-offcanvas-label" style="margin-bottom:-0.5rem">Condition</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-condition-form" method="post" action="#">
            <div class="form-group row">
                <div class="col-lg-12 mt-3 mt-lg-0">
                  <input type="hidden" id="sales_proposal_condition_id" name="sales_proposal_condition_id">
                    <label class="form-label">Condition Type <span class="text-danger">*</span></label>
                    <select class="form-control offcanvas-select2" name="condition_type" id="condition_type">
                        <option value="">--</option>
                        <option value="Before Final Approval">Before Final Approval</option>
                        <option value="Before Release">Before Release</option>
                        <!--<option value="After Release">After Release</option>-->
                    </select>
                </div>
            </div>
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Condition <span class="text-danger">*</span></label>
                <textarea class="form-control" id="approval_condition" rows="5" name="approval_condition" maxlength="500"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-condition" form="sales-proposal-condition-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>

<div>
  <div class="offcanvas offcanvas-end" tabindex="-1" id="sales-proposal-final-approval-offcanvas" aria-labelledby="sales-proposal-final-approval-offcanvas-label">
    <div class="offcanvas-header">
      <h2 id="sales-proposal-final-approval-offcanvas-label" style="margin-bottom:-0.5rem">Proceed Sales Proposal</h2>
      <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
      <div class="row">
        <div class="col-lg-12">
          <form id="sales-proposal-final-approval-form" method="post" action="#">
            <div class="form-group row">
              <div class="col-lg-12 mt-3 mt-lg-0">
                <label class="form-label">Approval Remarks <span class="text-danger">*</span></label>
                <textarea class="form-control" id="final_approval_remarks" name="final_approval_remarks" maxlength="500"></textarea>
              </div>
            </div>
          </form>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <button type="submit" class="btn btn-primary" id="submit-sales-proposal-proceed" form="sales-proposal-final-approval-form">Submit</button>
          <button class="btn btn-light-danger" data-bs-dismiss="offcanvas"> Close </button>
        </div>
      </div>
    </div>
  </div>
</div>