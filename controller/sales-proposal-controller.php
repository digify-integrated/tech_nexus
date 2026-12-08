<?php
header('Content-Type: application/json');
session_start();

# -------------------------------------------------------------
#
# Function: CustomerController
# Description: 
# The CustomerController class handles customer related operations and interactions.
#
# Parameters: None
#
# Returns: None
#
# -------------------------------------------------------------
class SalesProposalController {
    private $salesProposalModel;
    private $customerModel;
    private $productModel;
    private $bodyTypeModel;
    private $colorModel;
    private $userModel;
    private $productCategoryModel;
    private $productSubcategoryModel;
    private $contractorModel;
    private $systemSettingModel;
    private $companyModel;
    private $emailSettingModel;
    private $workCenterModel;
    private $notificationSettingModel;
    private $uploadSettingModel;
    private $fileExtensionModel;
    private $partsModel;
    private $pmsCatalogModel;
    private $systemModel;
    private $securityModel;

    # -------------------------------------------------------------
    #
    # Function: __construct
    # Description: 
    # The constructor initializes the object with the provided CustomerModel, UserModel and SecurityModel instances.
    # These instances are used for customer related, user related operations and security related operations, respectively.
    #
    # Parameters:
    # - @param SalesProposalModel $salesProposalModel     The SalesProposalModel instance for sales proposal related operations.
    # - @param CustomerModel $customerModel     The CustomerModel instance for customer related operations.
    # - @param ProductModel $productModel     The ProductModel instance for product related operations.
    # - @param UserModel $userModel     The UserModel instance for user related operations.
    # - @param SystemSettingModel $systemSettingModel     The SystemSettingModel instance for system setting related operations.
    # - @param CompanyModel $companyModel     The CompanyModel instance for company related operations.
    # - @param UploadSettingModel $uploadSettingModel     The UploadSettingModel instance for upload setting related operations.
    # - @param FileExtensionModel $fileExtensionModel     The FileExtensionModel instance for file extension related operations.
    # - @param SystemModel $systemModel   The SystemModel instance for system related operations.
    # - @param SecurityModel $securityModel   The SecurityModel instance for security related operations.
    #
    # Returns: None
    #
    # -------------------------------------------------------------
    public function __construct(SalesProposalModel $salesProposalModel, CustomerModel $customerModel, ProductModel $productModel, BodyTypeModel $bodyTypeModel, ColorModel $colorModel, ProductSubcategoryModel $productSubcategoryModel, ContractorModel $contractorModel, UserModel $userModel, CompanyModel $companyModel, SystemSettingModel $systemSettingModel, UploadSettingModel $uploadSettingModel, FileExtensionModel $fileExtensionModel, EmailSettingModel $emailSettingModel, WorkCenterModel $workCenterModel, PartsModel $partsModel, PMSCatalogModel $pmsCatalogModel, NotificationSettingModel $notificationSettingModel, SystemModel $systemModel, SecurityModel $securityModel) {
        $this->salesProposalModel = $salesProposalModel;
        $this->customerModel = $customerModel;
        $this->productModel = $productModel;
        $this->bodyTypeModel = $bodyTypeModel;
        $this->colorModel = $colorModel;
        $this->productSubcategoryModel = $productSubcategoryModel;
        $this->contractorModel = $contractorModel;
        $this->userModel = $userModel;
        $this->systemSettingModel = $systemSettingModel;
        $this->companyModel = $companyModel;
        $this->uploadSettingModel = $uploadSettingModel;
        $this->fileExtensionModel = $fileExtensionModel;
        $this->emailSettingModel = $emailSettingModel;
        $this->workCenterModel = $workCenterModel;
        $this->partsModel = $partsModel;
        $this->pmsCatalogModel = $pmsCatalogModel;
        $this->notificationSettingModel = $notificationSettingModel;
        $this->systemModel = $systemModel;
        $this->securityModel = $securityModel;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: handleRequest
    # Description: 
    # This method checks the request method and dispatches the corresponding transaction based on the provided transaction parameter.
    # The transaction determines which action should be performed.
    #
    # Parameters:
    # - $transaction (string): The type of transaction.
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function handleRequest(){
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $transaction = isset($_POST['transaction']) ? trim($_POST['transaction']) : null;

            switch ($transaction) {
                case 'save sales proposal':
                    $this->saveSalesProposal();
                    break;
                case 'save sales proposal unit':
                    $this->saveSalesProposalUnit();
                    break;
                case 'save sales proposal pms':
                    $this->saveSalesProposalPMS();
                    break;
                case 'save sales proposal pms parts':
                    $this->saveSalesProposalPMSParts();
                    break;
                case 'save sales proposal alternate pms parts':
                    $this->saveSalesProposalAlternatePMSParts();
                    break;
                case 'delete sales proposal alternate pms parts':
                    $this->deleteSalesProposalAlternatePMSParts();
                    break;
                case 'save sales proposal fuel':
                    $this->saveSalesProposalFuel();
                    break;
                case 'save sales proposal refinancing':
                    $this->saveSalesProposalRefinancing();
                    break;
                case 'save sales proposal accessories':
                    $this->saveSalesProposalAccessories();
                    break;
                case 'save sales proposal condition':
                    $this->saveSalesProposalCondition();
                    break;
                case 'save sales proposal job order':
                    $this->saveSalesProposalJobOrder();
                    break;
                case 'save sales proposal additional job order':
                    $this->saveSalesProposalAdditionalJobOrder();
                    break;
                case 'save sales proposal pricing computation':
                    $this->saveSalesProposalPricingComputation();
                    break;
                case 'save sales proposal other charges':
                    $this->saveSalesProposalOtherCharges();
                    break;
                case 'save sales proposal other product details':
                    $this->saveSalesProposalOtherProductDetails();
                    break;
                case 'save sales proposal renewal amount':
                    $this->saveSalesProposalRenewalAmount();
                    break;
                case 'save sales proposal deposit amount':
                    $this->saveSalesProposalDepositAmount();
                    break;
                case 'tag for initial approval':
                    $this->tagSalesProposalForInitialApproval();
                    break;
                case 'confirm deposit':
                    $this->confirmDeposit();
                    break;
                case 'waive deposit':
                    $this->waiveDeposit();
                    break;
                case 'tag for review':
                    $this->tagSalesProposalForReview();
                    break;
                case 'tag for ci':
                    $this->tagSalesProposalForCI();
                    break;
                case 'complete ci':
                    $this->tagCIAsComplete();
                    break;
                case 'sales proposal initial approval':
                    $this->tagSalesProposalInitialApproval();
                    break;
                case 'tag change request as complete':
                    $this->tagChangeRequestAsComplete();
                    break;
                case 'sales proposal final approval':
                    $this->tagSalesProposalFinalApproval();
                    break;
                case 'sales proposal reject':
                    $this->tagSalesProposalReject();
                    break;
                case 'sales installment approval':
                    $this->tagSalesInstallmentApprove();
                    break;
                case 'sales proposal cancel':
                    $this->tagSalesProposalCancel();
                    break;
                case 'sales proposal ci recommendation':
                    $this->tagSalesProposalCIRecommendation();
                    break;
                case 'sales proposal set to draft':
                    $this->tagSalesProposalSetToDraft();
                    break;
                case 'sales proposal other document':
                    $this->salesProposalOtherDocument();
                    break;
                case 'tag on process':
                    $this->tagSalesProposalOnProcess();
                    break;
                case 'tag ready for release':
                    $this->tagSalesProposalReadyForRelease();
                    break;
                case 'tag for DR':
                    $this->tagSalesProposalForDR();
                    break;
                case 'delete sales proposal accessories':
                    $this->deleteSalesProposalAccessories();
                    break;
                case 'delete sales proposal condition':
                    $this->deleteSalesProposalCondition();
                    break;
                case 'complete sales proposal condition':
                    $this->completeSalesProposalCondition();
                    break;
                case 'waive sales proposal condition':
                    $this->waiveSalesProposalCondition();
                    break;
                case 'delete sales proposal job order':
                    $this->deleteSalesProposalJobOrder();
                    break;
                case 'delete sales proposal other document':
                    $this->deleteSalesProposalOtherDocument();
                    break;
                case 'delete sales proposal pms parts':
                    $this->deleteSalesProposalPMSParts();
                    break;
                case 'delete sales proposal additional job order':
                    $this->deleteSalesProposalAdditionalJobOrder();
                    break;
                case 'delete sales proposal deposit amount':
                    $this->deleteSalesProposalDepositAmount();
                    break;
                case 'get sales proposal basic details':
                    $this->getSalesProposalBasicDetails();
                    break;
                case 'get sales proposal unit details':
                    $this->getSalesProposalUnitDetails();
                    break;
                case 'get sales proposal fuel details':
                    $this->getSalesProposalFuelDetails();
                    break;
                case 'get sales proposal refinancing details':
                    $this->getSalesProposalRefinancingDetails();
                    break;
                case 'get sales proposal accessories details':
                    $this->getSalesProposalAccessoriesDetails();
                    break;
                case 'get sales proposal accessories total details':
                    $this->getSalesProposalAccessoriesTotalDetails();
                    break;
                case 'get sales proposal job order details':
                    $this->getSalesProposalJobOrderDetails();
                    break;
                case 'get sales proposal condition details':
                    $this->getSalesProposalConditionDetails();
                    break;
                case 'get sales proposal job order total details':
                    $this->getSalesProposalJobOrderTotalDetails();
                    break;
                case 'get sales proposal additional job order details':
                    $this->getSalesProposalAdditionalJobOrderDetails();
                    break;
                case 'get sales proposal additional job order total details':
                    $this->getSalesProposalAdditionalJobOrderTotalDetails();
                    break;
                case 'get sales proposal deposit amount details':
                    $this->getSalesProposalDepositAmountDetails();
                    break;
                case 'get sales proposal pricing computation details':
                    $this->getSalesProposalPricingComputationDetails();
                    break;
                case 'get sales proposal other charges details':
                    $this->getSalesProposalOtherChargesDetails();
                    break;
                case 'get sales proposal other product details':
                    $this->getSalesProposalOtherProductDetails();
                    break;
                case 'get sales proposal renewal amount details':
                    $this->getSalesProposalRenewalAmountDetails();
                    break;
                case 'get sales proposal insurance request details':
                    $this->getSalesProposalInsuranceRequestDetails();
                    break;
                case 'get sales proposal confirmation details':
                    $this->getSalesProposalConfirmationDetails();
                    break;
                case 'get pms matrix sp total details':
                    $this->getSalesProposalPMSTotal();
                    break;
                case 'save sales proposal client confirmation':
                    $this->saveSalesProposalClientConfirmation();
                    break;
                case 'save sales proposal no deposit':
                    $this->saveSalesProposalNoDeposit();
                    break;
                case 'save sales proposal comaker confirmation':
                    $this->saveSalesProposalComakerConfirmation();
                    break;
                case 'save sales proposal quality control form':
                    $this->saveSalesProposalQualityControlForm();
                    break;
                case 'save sales proposal outgoing checklist':
                    $this->saveSalesProposalOutgoingChecklist();
                    break;
                case 'save sales proposal unit image':
                    $this->saveSalesProposalUnitImage();
                    break;
                case 'save sales proposal unit back':
                    $this->saveSalesProposalUnitBack();
                    break;
                case 'save sales proposal unit left':
                    $this->saveSalesProposalUnitLeft();
                    break;
                case 'save sales proposal unit right':
                    $this->saveSalesProposalUnitRight();
                    break;
                case 'save sales proposal unit interior':
                    $this->saveSalesProposalUnitInterior();
                    break;
                case 'save sales proposal additional job order confirmation':
                    $this->saveSalesProposalAdditionalJobOrderConfirmationImage();
                    break;
                case 'save sales proposal credit advice':
                    $this->saveSalesProposalCreditAdvice();
                    break;
                case 'save sales proposal new engine stencil':
                    $this->saveSalesProposalNewEngineStencil();
                    break;                   
                case 'save sales proposal pdc manual input':
                    $this->saveSalesProposalPDCManualInput();
                    break; 
                case 'delete sales proposal pdc manual input':
                    $this->deleteSalesProposalPDCManualInput();
                    break;
                case 'tag for release':
                    $this->tagSalesProposalAsReleased();
                    break;
                case 'generate PDC':
                    $this->generatePDC();
                    break;
                case 'save sales proposal progress job order':
                    $this->saveJobOrderProgress();
                    break;
                case 'paid job order':
                    $this->paidJobOrder();
                    break;
                case 'cancel paid job order':
                    $this->cancelPaidJobOrder();
                    break;
                case 'sales proposal job order cancel':
                    $this->cancelJobOrderProgress();
                    break;
                case 'save sales proposal progress additional job order':
                    $this->saveAdditionalJobOrderProgress();
                    break;
                case 'paid additional job order':
                    $this->paidAdditionalJobOrder();
                    break;
                case 'cancel paid additional job order':
                    $this->cancelPaidAdditionalJobOrder();
                    break;
                case 'sales proposal additional job order cancel':
                    $this->cancelAdditionalJobOrderProgress();
                    break;
                case 'generate pms alternate part':
                    $salesProposalRequestedPartsID = $_POST['sales_proposal_requested_parts_id'] ?? null;

                    if (!$salesProposalRequestedPartsID) {
                        echo json_encode([]);
                        exit;
                    }

                    $alternateParts = $this->salesProposalModel->getPMSAlternatePartsByRequestedPartID((int)$salesProposalRequestedPartsID);

                    echo json_encode($alternateParts);
                    exit;
                default:
                    echo json_encode(['success' => false, 'message' => 'Invalid transaction.']);
                    break;
            }
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Save methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposal
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        if(!empty($_POST['renewal_tag']) && !empty($_POST['application_source_id']) && !empty($_POST['company_id']) && !empty($_POST['product_type'] && !empty($_POST['first_due_date'])) && !empty($_POST['transaction_type']) && !empty($_POST['number_of_payments'])){
            $userID = $_SESSION['user_id'];
            $contactID = $_SESSION['contact_id'] ?? 1;
            $salesProposalID = isset($_POST['sales_proposal_id']) ? $_POST['sales_proposal_id'] : null;
            $customerID = $_POST['customer_id'];
            $renewalTag = htmlspecialchars($_POST['renewal_tag'], ENT_QUOTES, 'UTF-8');
            $applicationSourceID = htmlspecialchars($_POST['application_source_id'], ENT_QUOTES, 'UTF-8');
            $companyID = htmlspecialchars($_POST['company_id'], ENT_QUOTES, 'UTF-8');
            $productType = htmlspecialchars($_POST['product_type'], ENT_QUOTES, 'UTF-8');
            $transactionType = htmlspecialchars($_POST['transaction_type'], ENT_QUOTES, 'UTF-8');
            $financingInstitution = htmlspecialchars($_POST['financing_institution'], ENT_QUOTES, 'UTF-8');
            $comakerID = htmlspecialchars($_POST['comaker_id'], ENT_QUOTES, 'UTF-8');
            $additional_maker_id = htmlspecialchars($_POST['additional_maker_id'], ENT_QUOTES, 'UTF-8');
            $comaker_id2 = htmlspecialchars($_POST['comaker_id2'], ENT_QUOTES, 'UTF-8');
            $referredBy = htmlspecialchars($_POST['referred_by'], ENT_QUOTES, 'UTF-8');
            $commissionAmount = str_replace(',', '', $_POST['commission_amount']);
            $releaseDate = $this->systemModel->checkDate('empty', $_POST['release_date'], '', 'Y-m-d', '');
            $startDate = $this->systemModel->checkDate('empty', $_POST['start_date'], '', 'Y-m-d', '');
            $termLength = htmlspecialchars($_POST['term_length'], ENT_QUOTES, 'UTF-8');
            $termType = htmlspecialchars($_POST['term_type'], ENT_QUOTES, 'UTF-8');
            $numberOfPayments = htmlspecialchars($_POST['number_of_payments'], ENT_QUOTES, 'UTF-8');
            $paymentFrequency = htmlspecialchars($_POST['payment_frequency'], ENT_QUOTES, 'UTF-8');
            $firstDueDate = $this->systemModel->checkDate('empty', $_POST['first_due_date'], '', 'Y-m-d', '');
            $initialApprovingOfficer = htmlspecialchars($_POST['initial_approving_officer'], ENT_QUOTES, 'UTF-8');
            $finalApprovingOfficer = htmlspecialchars($_POST['final_approving_officer'], ENT_QUOTES, 'UTF-8');
            $remarks = htmlspecialchars($_POST['remarks'], ENT_QUOTES, 'UTF-8');
        
            $user = $this->userModel->getUserByID($userID);
        
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
        
            $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
            $total = $checkSalesProposalExist['total'] ?? 0;
        
            if ($total > 0) {            
                $this->salesProposalModel->updateSalesProposal($salesProposalID, $customerID, $comakerID, $additional_maker_id, $comaker_id2, $productType, $transactionType, $financingInstitution, $referredBy, $releaseDate, $startDate, $firstDueDate, $termLength, $termType, $numberOfPayments, $paymentFrequency, $remarks, $initialApprovingOfficer, $finalApprovingOfficer, $renewalTag, $applicationSourceID, $commissionAmount, $companyID, $userID);
                
                echo json_encode(['success' => true, 'insertRecord' => false, 'customerID' => $this->securityModel->encryptData($customerID), 'salesProposalID' => $this->securityModel->encryptData($salesProposalID)]);
                exit;
            } 
            else {                
                $pms_catalog_id = htmlspecialchars($_POST['pms_catalog_id'], ENT_QUOTES, 'UTF-8');
                $productID = htmlspecialchars($_POST['product_id'], ENT_QUOTES, 'UTF-8');
                $forRegistration = htmlspecialchars($_POST['for_registration'], ENT_QUOTES, 'UTF-8');
                $withCR = htmlspecialchars($_POST['with_cr'], ENT_QUOTES, 'UTF-8');
                $forTransfer = htmlspecialchars($_POST['for_transfer'], ENT_QUOTES, 'UTF-8');
                $forChangeColor = htmlspecialchars($_POST['for_change_color'], ENT_QUOTES, 'UTF-8');
                $newColor = htmlspecialchars($_POST['new_color'], ENT_QUOTES, 'UTF-8');
                $forChangeBody = htmlspecialchars($_POST['for_change_body'], ENT_QUOTES, 'UTF-8');
                $newBody = htmlspecialchars($_POST['new_body'], ENT_QUOTES, 'UTF-8');
                $forChangeEngine = htmlspecialchars($_POST['for_change_engine'], ENT_QUOTES, 'UTF-8');
                $newEngine = htmlspecialchars($_POST['new_engine'], ENT_QUOTES, 'UTF-8');
                $finalOrcrName = htmlspecialchars($_POST['final_orcr_name'], ENT_QUOTES, 'UTF-8');

                $dieselFuelQuantity = str_replace(',', '', $_POST['diesel_fuel_quantity']);
                $dieselPricePerLiter = str_replace(',', '', $_POST['diesel_price_per_liter']);
                $regularFuelQuantity = str_replace(',', '', $_POST['regular_fuel_quantity']);
                $regularPricePerliter = str_replace(',', '', $_POST['regular_price_per_liter']);
                $premiumFuelQuantity = str_replace(',', '', $_POST['premium_fuel_quantity']);
                $premiumPricePerliter = str_replace(',', '', $_POST['premium_price_per_liter']);
                $add_on_labor_rate = str_replace(',', '', $_POST['add_on_labor_rate']);
                $pms_labor_total = str_replace(',', '', $_POST['pms_labor_total']);
                $add_on_consumables_rate = str_replace(',', '', $_POST['add_on_consumables_rate']);
                $pms_consumable_total = str_replace(',', '', $_POST['pms_consumable_total']);

                $refEngineNo = htmlspecialchars($_POST['ref_engine_no'], ENT_QUOTES, 'UTF-8');
                $refChassisNo = htmlspecialchars($_POST['ref_chassis_no'], ENT_QUOTES, 'UTF-8');
                $refChassisNo = str_replace(['-', ' '], '', $refChassisNo);
                $refPlateNo = htmlspecialchars($_POST['ref_plate_no'], ENT_QUOTES, 'UTF-8');
                $orcrNo = $_POST['orcr_no'];
                $receivedFrom = $_POST['received_from'];
                $receivedFromAddress = $_POST['received_from_address'];
                $receivedFromIDType = $_POST['received_from_id_type'];
                $receivedFromIDNumber = $_POST['received_from_id_number'];
                $unitDescription = $_POST['unit_description'];
                $orcrDate = $this->systemModel->checkDate('empty', $_POST['orcr_date'], '', 'Y-m-d', '');
                $orcrExpiryDate = $this->systemModel->checkDate('empty', $_POST['orcr_expiry_date'], '', 'Y-m-d', '');

                $deliverPrice = str_replace(',', '', $_POST['delivery_price']);
                $nominalDiscount = str_replace(',', '', $_POST['nominal_discount']);
                $addOnCharge = str_replace(',', '', $_POST['add_on_charge']);
                $totalDeliveryPrice = str_replace(',', '', $_POST['total_delivery_price']);
                $costOfAccessories = str_replace(',', '', $_POST['cost_of_accessories']);
                $reconditioningCost = str_replace(',', '', $_POST['reconditioning_cost']);
                $subtotal = str_replace(',', '', $_POST['subtotal']);
                $downpayment = str_replace(',', '', $_POST['downpayment']);
                $outstandingBalance = str_replace(',', '', $_POST['outstanding_balance']);
                $amountFinanced = str_replace(',', '', $_POST['amount_financed']);
                $pnAmount = str_replace(',', '', $_POST['pn_amount']);
                $repaymentAmount = str_replace(',', '', $_POST['repayment_amount']);
                $interestRate = str_replace(',', '', $_POST['interest_rate']);

                $insuranceCoverage = str_replace(',', '', $_POST['insurance_coverage']);
                $insurancePremium = str_replace(',', '', $_POST['insurance_premium']);
                $handlingFee = str_replace(',', '', $_POST['handling_fee']);
                $transferFee = str_replace(',', '', $_POST['transfer_fee']);
                $registrationFee = str_replace(',', '', $_POST['registration_fee']);
                $docStampTax = str_replace(',', '', $_POST['doc_stamp_tax']);
                $transactionFee = str_replace(',', '', $_POST['transaction_fee']);
                $totalOtherCharges = str_replace(',', '', $_POST['total_other_charges']);

                $insurancePremiumDiscount = str_replace(',', '', $_POST['insurance_premium_discount']);
                $insurancePremiumSubtotal = str_replace(',', '', $_POST['insurance_premium_subtotal']);
                $handlingFeeDiscount = str_replace(',', '', $_POST['handling_fee_discount']);
                $handlingFeeSubtotal = str_replace(',', '', $_POST['handling_fee_subtotal']);
                $transferFeeDiscount = str_replace(',', '', $_POST['transfer_fee_discount']);
                $transferFeeSubtotal = str_replace(',', '', $_POST['transfer_fee_subtotal']);
                $docStampTaxDiscount = str_replace(',', '', $_POST['doc_stamp_tax_discount']);
                $docStampTaxSubtotal = str_replace(',', '', $_POST['doc_stamp_tax_subtotal']);
                $transactionFeeDiscount = str_replace(',', '', $_POST['transaction_fee_discount']);
                $transactionFeeSubtotal = str_replace(',', '', $_POST['transaction_fee_subtotal']);

                $registrationSecondYear = str_replace(',', '', $_POST['registration_second_year']);
                $registrationThirdYear = str_replace(',', '', $_POST['registration_third_year']);
                $registrationFourthYear = str_replace(',', '', $_POST['registration_fourth_year']);
                $insuranceCoverageSecondYear = str_replace(',', '', $_POST['insurance_coverage_second_year']);
                $insuranceCoverageThirdYear = str_replace(',', '', $_POST['insurance_coverage_third_year']);
                $insuranceCoverageFourthYear = str_replace(',', '', $_POST['insurance_coverage_fourth_year']);
                $insurancePremiumSecondYear = str_replace(',', '', $_POST['insurance_premium_second_year']);
                $insurancePremiumThirdYear = str_replace(',', '', $_POST['insurance_premium_third_year']);
                $insurancePremiumFourthYear = str_replace(',', '', $_POST['insurance_premium_fourth_year']);

                $productDetails = $this->productModel->getProduct($productID);
                $productStatus = $productDetails['product_status'] ?? 'Draft';

                $countSalesProposalWithApplication = $this->salesProposalModel->countSalesProposalWithApplication($salesProposalID, $productID)['total'] ?? 0;

                if(($productStatus == 'With Application' || $countSalesProposalWithApplication > 0) && $productType == 'Unit'){
                    echo json_encode(['success' => false, 'withApplication' => true, 'productStatus' => $productDetails['product_status']]);
                    exit;
                }

                $salesProposalNumber = $this->systemSettingModel->getSystemSetting(6)['value'] + 1;

                $salesProposalID = $this->salesProposalModel->insertSalesProposal($salesProposalNumber, $customerID, $comakerID, $additional_maker_id, $comaker_id2, $productType, $transactionType, $financingInstitution, $referredBy, $releaseDate, $startDate, $firstDueDate, $termLength, $termType, $numberOfPayments, $paymentFrequency, $remarks, $userID, $initialApprovingOfficer, $finalApprovingOfficer, $renewalTag, $applicationSourceID, $commissionAmount, $companyID, $pms_catalog_id, $add_on_labor_rate, $pms_labor_total, $add_on_consumables_rate, $pms_consumable_total, $userID);

                $this->systemSettingModel->updateSystemSettingValue(6, $salesProposalNumber, $userID);

                if($productType == 'Unit'){
                    $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, $productID, $forRegistration, $withCR, $forTransfer, $forChangeColor, $newColor, $forChangeBody, $newBody, $forChangeEngine, $newEngine, $finalOrcrName, $userID);
                    $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, '', '', '', '', '', '', $userID);
                    $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', '', $userID);
                }
                else if($productType == 'Repair'){
                    $this->salesProposalModel->updateSalesProposalRepairProduct($salesProposalID, 955, $userID);
                }
                else if($productType == 'Fuel'){
                    $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, $dieselFuelQuantity, $dieselPricePerLiter, $regularFuelQuantity, $regularPricePerliter, $premiumFuelQuantity, $premiumPricePerliter, $userID);
                    $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', $userID);
                    $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', '', $userID);
                }
                else if ($productType == 'PMS') {
                    $pms_catalog_id = htmlspecialchars($_POST['pms_catalog_id'] ?? '', ENT_QUOTES, 'UTF-8');

                    // Fetch existing catalog ID and update if changed
                    $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
                    $current_pms_catalog_id = $salesProposalDetails['pms_catalog_id'] ?? null;

                    if ((string)$current_pms_catalog_id !== (string)$pms_catalog_id) {
                        $this->salesProposalModel->updateSalesProposalPMSCatalog($salesProposalID, $pms_catalog_id, $userID);
                    }

                    // Safely extract incoming pms_matrix_id values across all potential input formats
                    $pms_matrix_ids = [];

                    if (isset($_POST['pms_matrix_id'])) {
                        if (is_array($_POST['pms_matrix_id'])) {
                            $pms_matrix_ids = $_POST['pms_matrix_id'];
                        } else {
                            // Parse raw HTTP input to capture duplicate key structures (e.g. pms_matrix_id=1&pms_matrix_id=2)
                            $rawInput = file_get_contents('php://input');
                            preg_match_all('/(?:^|&)pms_matrix_id=([^&]*)/', $rawInput, $matches);

                            if (!empty($matches[1])) {
                                $pms_matrix_ids = array_map('urldecode', $matches[1]);
                            } else {
                                // Fallback for single value or comma-separated string ("1,2")
                                $pms_matrix_ids = explode(',', $_POST['pms_matrix_id']);
                            }
                        }
                    }

                    // Clean, sanitize, and sort incoming matrix IDs
                    $new_pms_matrix_ids = array_values(array_unique(array_filter(array_map('intval', $pms_matrix_ids))));
                    sort($new_pms_matrix_ids);

                    // Fetch existing matrix IDs from database
                    $existing_pms_matrix_ids = $this->salesProposalModel->getSalesProposalPMSMatrixIDs($salesProposalID);
                    if (!is_array($existing_pms_matrix_ids)) {
                        $existing_pms_matrix_ids = [];
                    }
                    $existing_pms_matrix_ids = array_values(array_unique(array_map('intval', $existing_pms_matrix_ids)));
                    sort($existing_pms_matrix_ids);

                    // Only update matrix & required parts if matrix choices actually changed
                    $has_matrix_changed = ($new_pms_matrix_ids !== $existing_pms_matrix_ids);

                    if ($has_matrix_changed) {
                        $this->salesProposalModel->deleteSalesProposalPMSMatrix($salesProposalID);
                        $this->salesProposalModel->deleteRequiredSalesProposalParts($salesProposalID);

                        if (!empty($new_pms_matrix_ids)) {
                            // 1. Insert updated matrix records
                            foreach ($new_pms_matrix_ids as $pms_matrix_id) {
                                $this->salesProposalModel->insertSalesProposalPMSMatrix(
                                    $salesProposalID,
                                    $pms_matrix_id,
                                    $userID
                                );

                                $pmsMatrixDetails = $this->pmsCatalogModel->getPMSMatrix($pms_matrix_id);

                                $this->salesProposalModel->insertSalesProposalJobOrder(
                                    $salesProposalID,
                                    $pmsMatrixDetails['odometer'] . ' ' . $pmsMatrixDetails['months_interval'] . ' PMS',
                                    0,
                                    '',
                                    $userID
                                );
                            }

                            // 2. Insert unique auto-required parts tied to matrix selections
                            $this->salesProposalModel->insertSalesProposalUniquePMSParts(
                                $salesProposalID,
                                $new_pms_matrix_ids,
                                $userID
                            );
                        }
                    }
                }
                else if($productType == 'Brand New' || $productType == 'Refinancing' || $productType == 'Restructure'){
                    if($productType == 'Brand New'){
                        $stockNumber = 'BN'. $salesProposalNumber;
                    }
                    else if($productType == 'Restructure'){
                        $stockNumber = 'RES'. $salesProposalNumber;
                    }
                    else{
                        $stockNumber = 'REF'. $salesProposalNumber;
                    }

                    $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, $stockNumber, $refEngineNo, $refChassisNo, $refPlateNo, $orcrNo, $orcrDate, $orcrExpiryDate, $receivedFrom, $receivedFromAddress, $receivedFromIDType, $receivedFromIDNumber, $unitDescription, $userID);
                    $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', $userID);
                    $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, '', '', '', '', '', '', $userID);
                }

                $this->salesProposalModel->insertSalesProposalPricingComputation($salesProposalID, $deliverPrice, $costOfAccessories, $reconditioningCost, $subtotal, $downpayment, $outstandingBalance, $amountFinanced, $pnAmount, $repaymentAmount, $interestRate, $nominalDiscount, $totalDeliveryPrice, $addOnCharge, $userID);

                $this->salesProposalModel->insertSalesProposalOtherCharges($salesProposalID, $insuranceCoverage, $insurancePremium, $handlingFee, $transferFee, $registrationFee, $docStampTax, $transactionFee, $totalOtherCharges, $insurancePremiumDiscount, $insurancePremiumSubtotal, $handlingFeeDiscount, $handlingFeeSubtotal, $transferFeeDiscount, $transferFeeSubtotal, $docStampTaxDiscount, $docStampTaxSubtotal, $transactionFeeDiscount, $transactionFeeSubtotal, $userID);

                $this->salesProposalModel->insertSalesProposalRenewalAmount($salesProposalID, $registrationSecondYear, $registrationThirdYear, $registrationFourthYear, $insuranceCoverageSecondYear, $insuranceCoverageThirdYear, $insuranceCoverageFourthYear, $insurancePremiumSecondYear, $insurancePremiumThirdYear, $insurancePremiumFourthYear, $userID);

                echo json_encode(['success' => true, 'insertRecord' => true, 'customerID' => $this->securityModel->encryptData($customerID), 'salesProposalID' => $this->securityModel->encryptData($salesProposalID)]);
                exit;
            }
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalUnit
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalUnit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = isset($_POST['sales_proposal_id']) ? $_POST['sales_proposal_id'] : null;
        $productID = htmlspecialchars($_POST['product_id'], ENT_QUOTES, 'UTF-8');
        $forRegistration = htmlspecialchars($_POST['for_registration'], ENT_QUOTES, 'UTF-8');
        $forChangeColor = htmlspecialchars($_POST['for_change_color'], ENT_QUOTES, 'UTF-8');
        $withCR = htmlspecialchars($_POST['with_cr'], ENT_QUOTES, 'UTF-8');
        $forTransfer = htmlspecialchars($_POST['for_transfer'], ENT_QUOTES, 'UTF-8');
        $newColor = htmlspecialchars($_POST['new_color'], ENT_QUOTES, 'UTF-8');
        $forChangeBody = htmlspecialchars($_POST['for_change_body'], ENT_QUOTES, 'UTF-8');
        $newBody = htmlspecialchars($_POST['new_body'], ENT_QUOTES, 'UTF-8');
        $forChangeEngine = htmlspecialchars($_POST['for_change_engine'], ENT_QUOTES, 'UTF-8');
        $newEngine = htmlspecialchars($_POST['new_engine'], ENT_QUOTES, 'UTF-8');
        $finalOrcrName = htmlspecialchars($_POST['final_orcr_name'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {            
            $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, $productID, $forRegistration, $withCR, $forTransfer, $forChangeColor, $newColor, $forChangeBody, $newBody, $forChangeEngine, $newEngine, $finalOrcrName, $userID);
            $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, '', '', '', '', '', '', $userID);
            $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', '', $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalFuel
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalPMS() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $userID = $_SESSION['user_id'] ?? null;
        $salesProposalID = $_POST['sales_proposal_id'] ?? null;
        $pms_product_id = $_POST['pms_product_id'] ?? null;
        $pms_catalog_id = htmlspecialchars($_POST['pms_catalog_id'] ?? '', ENT_QUOTES, 'UTF-8');
        $add_on_labor_rate = str_replace(',', '', $_POST['add_on_labor_rate']);
        $pms_labor_total = str_replace(',', '', $_POST['pms_labor_total']);
        $add_on_consumables_rate = str_replace(',', '', $_POST['add_on_consumables_rate']);
        $pms_consumable_total = str_replace(',', '', $_POST['pms_consumable_total']);

        if (!$userID || !$salesProposalID) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
            exit;
        }

        $user = $this->userModel->getUserByID($userID);

        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;

        if ($total > 0) {
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);

            // STEP 1: Update catalog ID only if it actually changed
            $this->salesProposalModel->updateSalesProposalPMSDetails($salesProposalID, $pms_product_id, $pms_catalog_id, $add_on_labor_rate, $pms_labor_total, $add_on_consumables_rate, $pms_consumable_total, $userID);

            // Parse incoming pms_matrix_id safely
            $pms_matrix_ids = [];

            if (isset($_POST['pms_matrix_id'])) {
                if (is_array($_POST['pms_matrix_id'])) {
                    $pms_matrix_ids = $_POST['pms_matrix_id'];
                } else {
                    // Parse raw HTTP body to capture duplicate keys (e.g., pms_matrix_id=1&pms_matrix_id=2)
                    $rawInput = file_get_contents('php://input');
                    preg_match_all('/(?:^|&)pms_matrix_id=([^&]*)/', $rawInput, $matches);

                    if (!empty($matches[1])) {
                        $pms_matrix_ids = array_map('urldecode', $matches[1]);
                    } else {
                        // Fallback for single value or comma-separated string ("1,2")
                        $pms_matrix_ids = explode(',', $_POST['pms_matrix_id']);
                    }
                }
            }

            // Clean incoming values: extract unique positive integers and sort for consistent comparison
            $new_pms_matrix_ids = array_values(array_unique(array_filter(array_map('intval', $pms_matrix_ids))));
            sort($new_pms_matrix_ids);

            // STEP 2: Fetch existing matrix IDs for this proposal
            $existing_pms_matrix_ids = $this->salesProposalModel->getSalesProposalPMSMatrixIDs($salesProposalID); // returns array of ints
            if (!is_array($existing_pms_matrix_ids)) {
                $existing_pms_matrix_ids = [];
            }
            $existing_pms_matrix_ids = array_values(array_unique(array_map('intval', $existing_pms_matrix_ids)));
            sort($existing_pms_matrix_ids);

            // STEP 3: Compare existing vs new matrix IDs
            $has_matrix_changed = ($new_pms_matrix_ids !== $existing_pms_matrix_ids);

            // Only delete & re-insert IF the matrix selections have actually changed
            if ($has_matrix_changed) {
                // Delete previous entries first
                $this->salesProposalModel->deleteSalesProposalPMSMatrix($salesProposalID);
                $this->salesProposalModel->deleteRequiredSalesProposalParts($salesProposalID);

                if (!empty($new_pms_matrix_ids)) {
                    // Insert matrix items
                    foreach ($new_pms_matrix_ids as $pms_matrix_id) {
                        $this->salesProposalModel->insertSalesProposalPMSMatrix(
                            $salesProposalID,
                            $pms_matrix_id,
                            $userID
                        );
                    }

                    // Insert unique auto-required parts tied to these matrix IDs
                    $this->salesProposalModel->insertSalesProposalUniquePMSParts(
                        $salesProposalID,
                        $new_pms_matrix_ids,
                        $userID
                    );
                }
            }

            echo json_encode(['success' => true, 'insertRecord' => false, 'matrixChanged' => $has_matrix_changed]);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Sales proposal not found.']);
        exit;
    }

    public function saveSalesProposalPMSParts() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $userID = $_SESSION['user_id'] ?? null;
        $salesProposalID = $_POST['sales_proposal_id'] ?? null;
        $partID = $_POST['part_id'] ?? null;
        $requiredQuantity = (float)($_POST['required_quantity'] ?? 0);

        if (!$userID || !$salesProposalID || !$partID || $requiredQuantity <= 0) {
            echo json_encode(['success' => false, 'message' => 'Please provide a valid part and quantity.']);
            exit;
        }

        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;

        if ($total > 0) {
            // STEP 1: Check if part is already added to this sales proposal
            $partExists = $this->salesProposalModel->checkSalesProposalPartExists($salesProposalID, $partID);

            if ($partExists) {
                echo json_encode(['success' => false, 'message' => 'This part has already been added to the proposal.']);
                exit;
            }

            // STEP 2: Fetch part price and insert with is_required = 'No'
            $inserted = $this->salesProposalModel->insertSalesProposalCustomPart(
                (int)$salesProposalID, 
                (int)$partID, 
                $requiredQuantity, 
                (int)$userID
            );

            if ($inserted) {
                echo json_encode(['success' => true, 'message' => 'Part added successfully.']);
                exit;
            } else {
                echo json_encode(['success' => false, 'message' => 'Part record not found or could not be inserted.']);
                exit;
            }
        }

        echo json_encode(['success' => false, 'message' => 'Sales proposal not found.']);
        exit;
    }

    public function saveSalesProposalAlternatePMSParts() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $userID = $_SESSION['user_id'] ?? null;
        $salesProposalRequestedPartsID = $_POST['sales_proposal_requested_parts_id'] ?? null;
        $alternatePartID = !empty($_POST['alternate_part_id']) ? (int)$_POST['alternate_part_id'] : null;

        if (!$userID) {
            echo json_encode(['success' => false, 'message' => 'User session expired. Please log in again.']);
            exit;
        }

        if (!$salesProposalRequestedPartsID) {
            echo json_encode(['success' => false, 'message' => 'Missing requested part ID.']);
            exit;
        }

        $user = $this->userModel->getUserByID($userID);
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $updated = $this->salesProposalModel->updateSalesProposalAlternatePart(
            (int)$salesProposalRequestedPartsID,
            $alternatePartID,
            (int)$userID
        );

        if ($updated) {
            echo json_encode(['success' => true, 'message' => 'Alternate part saved successfully.']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to update alternate part.']);
        exit;
    }

    public function deleteSalesProposalAlternatePMSParts() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $userID = $_SESSION['user_id'] ?? null;
        $salesProposalRequestedPartsID = $_POST['sales_proposal_requested_parts_id'] ?? null;

        if (!$userID) {
            echo json_encode(['success' => false, 'message' => 'User session expired. Please log in again.']);
            exit;
        }

        if (!$salesProposalRequestedPartsID) {
            echo json_encode(['success' => false, 'message' => 'Missing requested part ID.']);
            exit;
        }

        $user = $this->userModel->getUserByID($userID);
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        // Pass null as alternate_part_id to revert to original part
        $reverted = $this->salesProposalModel->resetSalesProposalAlternatePart(
            (int)$salesProposalRequestedPartsID,
            (int)$userID
        );

        if ($reverted) {
            echo json_encode(['success' => true, 'message' => 'Reverted to original part successfully.']);
            exit;
        }

        echo json_encode(['success' => false, 'message' => 'Failed to revert alternate part.']);
        exit;
    }

    public function saveSalesProposalFuel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = isset($_POST['sales_proposal_id']) ? $_POST['sales_proposal_id'] : null;
        $dieselFuelQuantity = str_replace(',', '', $_POST['diesel_fuel_quantity']);
        $dieselPricePerLiter = str_replace(',', '', $_POST['diesel_price_per_liter']);
        $regularFuelQuantity = str_replace(',', '', $_POST['regular_fuel_quantity']);
        $regularPricePerliter = str_replace(',', '', $_POST['regular_price_per_liter']);
        $premiumFuelQuantity = str_replace(',', '', $_POST['premium_fuel_quantity']);
        $premiumPricePerliter = str_replace(',', '', $_POST['premium_price_per_liter']);
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {            
            $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, $dieselFuelQuantity, $dieselPricePerLiter, $regularFuelQuantity, $regularPricePerliter, $premiumFuelQuantity, $premiumPricePerliter, $userID);
            $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', $userID);
            $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', '', $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalRefinancing
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalRefinancing() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = isset($_POST['sales_proposal_id']) ? $_POST['sales_proposal_id'] : null;
        $refEngineNo = htmlspecialchars($_POST['ref_engine_no'], ENT_QUOTES, 'UTF-8');
        $refChassisNo = htmlspecialchars($_POST['ref_chassis_no'], ENT_QUOTES, 'UTF-8');
        $refChassisNo = str_replace(['-', ' '], '', $refChassisNo);
        $refPlateNo = htmlspecialchars($_POST['ref_plate_no'], ENT_QUOTES, 'UTF-8');
        $orcrNo = $_POST['orcr_no'];
        $receivedFrom = $_POST['received_from'];
        $receivedFromAddress = $_POST['received_from_address'];
        $receivedFromIDType = $_POST['received_from_id_type'];
        $receivedFromIDNumber = $_POST['received_from_id_number'];
        $unitDescription = $_POST['unit_description'];
        $orcrDate = $this->systemModel->checkDate('empty', $_POST['orcr_date'], '', 'Y-m-d', '');
        $orcrExpiryDate = $this->systemModel->checkDate('empty', $_POST['orcr_expiry_date'], '', 'Y-m-d', '');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {            
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
            $productType = $salesProposalDetails['product_type'];
            
            if($productType == 'Brand New'){
                $stockNumber = 'BN'. $salesProposalNumber;
            }
            else if($productType == 'Restructure'){
                $stockNumber = 'RES'. $salesProposalNumber;
            }
            else{
                $stockNumber = 'REF'. $salesProposalNumber;
            }

            $this->salesProposalModel->updateSalesProposalRefinancing($salesProposalID, $stockNumber, $refEngineNo, $refChassisNo, $refPlateNo, $orcrNo, $orcrDate, $orcrExpiryDate, $receivedFrom, $receivedFromAddress, $receivedFromIDType, $receivedFromIDNumber, $unitDescription, $userID);
            $this->salesProposalModel->updateSalesProposalUnit($salesProposalID, '', '', '', '', '', '', '', '', '', '', '', $userID);
            $this->salesProposalModel->updateSalesProposalFuel($salesProposalID, '', '', '', '', '', '', $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalClientConfirmation
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalClientConfirmation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $confirmationImageFileName = $_FILES['client_confirmation_image']['name'];
            $confirmationImageFileSize = $_FILES['client_confirmation_image']['size'];
            $confirmationImageFileError = $_FILES['client_confirmation_image']['error'];
            $confirmationImageTempName = $_FILES['client_confirmation_image']['tmp_name'];
            $confirmationImageFileExtension = explode('.', $confirmationImageFileName);
            $confirmationImageActualFileExtension = strtolower(end($confirmationImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientConfirmationImage = !empty($salesProposalDetails['client_confirmation']) ? '.' . $salesProposalDetails['client_confirmation'] : null;
    
            if(file_exists($clientConfirmationImage)){
                if (!unlink($clientConfirmationImage)) {
                    echo json_encode(['success' => false, 'message' => 'Client confirmation image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(11);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(11);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($confirmationImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($confirmationImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the client confirmation image.']);
                exit;
            }
            
            if($confirmationImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($confirmationImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The client confirmation image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $confirmationImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/client_confirmation/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/client_confirmation/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($confirmationImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalClientConfirmation($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalNoDeposit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $confirmationImageFileName = $_FILES['no_deposit_image']['name'];
            $confirmationImageFileSize = $_FILES['no_deposit_image']['size'];
            $confirmationImageFileError = $_FILES['no_deposit_image']['error'];
            $confirmationImageTempName = $_FILES['no_deposit_image']['tmp_name'];
            $confirmationImageFileExtension = explode('.', $confirmationImageFileName);
            $confirmationImageActualFileExtension = strtolower(end($confirmationImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientConfirmationImage = !empty($salesProposalDetails['no_deposit_approval']) ? '.' . $salesProposalDetails['no_deposit_approval'] : null;
    
            if(file_exists($clientConfirmationImage)){
                if (!unlink($clientConfirmationImage)) {
                    echo json_encode(['success' => false, 'message' => 'No deposit approval image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(11);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(11);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($confirmationImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($confirmationImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the no deposit approval image.']);
                exit;
            }
            
            if($confirmationImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($confirmationImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The no deposit approval image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $confirmationImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/no_deposit_approval/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/no_deposit_approval/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($confirmationImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalNoDeposit($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalComakerConfirmation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $confirmationImageFileName = $_FILES['comaker_confirmation_image']['name'];
            $confirmationImageFileSize = $_FILES['comaker_confirmation_image']['size'];
            $confirmationImageFileError = $_FILES['comaker_confirmation_image']['error'];
            $confirmationImageTempName = $_FILES['comaker_confirmation_image']['tmp_name'];
            $confirmationImageFileExtension = explode('.', $confirmationImageFileName);
            $confirmationImageActualFileExtension = strtolower(end($confirmationImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientConfirmationImage = !empty($salesProposalDetails['comaker_confirmation']) ? '.' . $salesProposalDetails['comaker_confirmation'] : null;
    
            if(file_exists($clientConfirmationImage)){
                if (!unlink($clientConfirmationImage)) {
                    echo json_encode(['success' => false, 'message' => 'Comaker confirmation image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(11);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(11);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($confirmationImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($confirmationImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the comaker confirmation image.']);
                exit;
            }
            
            if($confirmationImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($confirmationImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The comaker confirmation image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $confirmationImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/comaker_confirmation/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/comaker_confirmation/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($confirmationImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalComakerConfirmation($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalQualityControlForm
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalQualityControlForm() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $qualityControlImageFileName = $_FILES['quality_control_image']['name'];
            $qualityControlImageFileSize = $_FILES['quality_control_image']['size'];
            $qualityControlImageFileError = $_FILES['quality_control_image']['error'];
            $qualityControlImageTempName = $_FILES['quality_control_image']['tmp_name'];
            $qualityControlImageFileExtension = explode('.', $qualityControlImageFileName);
            $qualityControlImageActualFileExtension = strtolower(end($qualityControlImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientqualityControlImage = !empty($salesProposalDetails['quality_control_form']) ? '.' . $salesProposalDetails['quality_control_form'] : null;
    
            if(file_exists($clientqualityControlImage)){
                if (!unlink($clientqualityControlImage)) {
                    echo json_encode(['success' => false, 'message' => 'Quality control form image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(14);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(14);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($qualityControlImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($qualityControlImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the quality control form image.']);
                exit;
            }
            
            if($qualityControlImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($qualityControlImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The quality control form image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $qualityControlImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/quality_control_form/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/quality_control_form/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($qualityControlImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalQualityControlForm($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalOutgoingChecklist
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalOutgoingChecklist() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['outgoing_checklist_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['outgoing_checklist_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['outgoing_checklist_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['outgoing_checklist_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['outgoing_checklist']) ? '.' . $salesProposalDetails['outgoing_checklist'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Outgoing checklist form image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the outgoing checklist image.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The outgoing checklist image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

             $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/outgoing_checklist/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/outgoing_checklist/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalOutgoingChecklist($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalUnitImage
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalUnitImage() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['unit_image_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['unit_image_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['unit_image_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['unit_image_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['unit_image']) ? '.' . $salesProposalDetails['unit_image'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Unit image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit image.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/unit_image/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/unit_image/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalUnitImage($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalUnitBack() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['unit_back_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['unit_back_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['unit_back_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['unit_back_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['unit_back']) ? '.' . $salesProposalDetails['unit_back'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Unit back cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit back.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit back exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/unit_back/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/unit_back/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalUnitBack($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalUnitLeft() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['unit_left_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['unit_left_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['unit_left_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['unit_left_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['unit_left']) ? '.' . $salesProposalDetails['unit_left'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Unit left cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit left.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit left exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/unit_left/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/unit_left/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalUnitLeft($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalUnitRight() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['unit_right_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['unit_right_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['unit_right_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['unit_right_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['unit_right']) ? '.' . $salesProposalDetails['unit_right'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Unit right cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit right.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit right exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/unit_right/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/unit_right/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalUnitRight($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }

    public function saveSalesProposalUnitInterior() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['unit_interior_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['unit_interior_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['unit_interior_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['unit_interior_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['unit_interior']) ? '.' . $salesProposalDetails['unit_interior'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Unit interior cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit interior.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit interior exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/unit_interior/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/unit_interior/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalUnitInterior($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalAdditionalJobOrderConfirmationImage
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalAdditionalJobOrderConfirmationImage() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $outgoingChecklistImageFileName = $_FILES['additional_job_order_confirmation_image']['name'];
            $outgoingChecklistImageFileSize = $_FILES['additional_job_order_confirmation_image']['size'];
            $outgoingChecklistImageFileError = $_FILES['additional_job_order_confirmation_image']['error'];
            $outgoingChecklistImageTempName = $_FILES['additional_job_order_confirmation_image']['tmp_name'];
            $outgoingChecklistImageFileExtension = explode('.', $outgoingChecklistImageFileName);
            $outgoingChecklistImageActualFileExtension = strtolower(end($outgoingChecklistImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientoutgoingChecklistImage = !empty($salesProposalDetails['additional_job_order_confirmation']) ? '.' . $salesProposalDetails['additional_job_order_confirmation'] : null;
    
            if(file_exists($clientoutgoingChecklistImage)){
                if (!unlink($clientoutgoingChecklistImage)) {
                    echo json_encode(['success' => false, 'message' => 'Additional job order confirmation cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(16);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(16);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($outgoingChecklistImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($outgoingChecklistImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the unit image.']);
                exit;
            }
            
            if($outgoingChecklistImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($outgoingChecklistImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The unit image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $outgoingChecklistImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/additional_job_order_confirmation/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/additional_job_order_confirmation/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($outgoingChecklistImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalAdditionalJobOrderConfirmationImage($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalNewEngineStencil
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalNewEngineStencil() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $stencilImageFileName = $_FILES['new_engine_stencil_image']['name'];
            $stencilImageFileSize = $_FILES['new_engine_stencil_image']['size'];
            $stencilImageFileError = $_FILES['new_engine_stencil_image']['error'];
            $stencilImageTempName = $_FILES['new_engine_stencil_image']['tmp_name'];
            $stencilImageFileExtension = explode('.', $stencilImageFileName);
            $stencilImageActualFileExtension = strtolower(end($stencilImageFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientstencilImage = !empty($salesProposalDetails['new_engine_stencil']) ? '.' . $salesProposalDetails['new_engine_stencil'] : null;
    
            if(file_exists($clientstencilImage)){
                if (!unlink($clientstencilImage)) {
                    echo json_encode(['success' => false, 'message' => 'New engine stencil image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(13);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(13);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($stencilImageActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($stencilImageTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the new engine stencil image.']);
                exit;
            }
            
            if($stencilImageFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($stencilImageFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The new engine stencil image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $stencilImageActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/new_engine_stencil/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/new_engine_stencil/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($stencilImageTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalStencil($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalCreditAdvice
    # Description: 
    # Updates the existing sales proposal if it exists; otherwise, inserts a new sales proposal.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalCreditAdvice() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'] ?? 1;
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if ($total > 0) {
            $creditAdviceFileName = $_FILES['credit_advice_image']['name'];
            $creditAdviceFileSize = $_FILES['credit_advice_image']['size'];
            $creditAdviceFileError = $_FILES['credit_advice_image']['error'];
            $creditAdviceTempName = $_FILES['credit_advice_image']['tmp_name'];
            $creditAdviceFileExtension = explode('.', $creditAdviceFileName);
            $creditAdviceActualFileExtension = strtolower(end($creditAdviceFileExtension));

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $clientcreditAdvice = !empty($salesProposalDetails['credit_advice']) ? '.' . $salesProposalDetails['credit_advice'] : null;;
    
            if(file_exists($clientcreditAdvice)){
                if (!unlink($clientcreditAdvice)) {
                    echo json_encode(['success' => false, 'message' => 'Credit advice image cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(12);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(12);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($creditAdviceActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($creditAdviceTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the credit advice image.']);
                exit;
            }
            
            if($creditAdviceFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($creditAdviceFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The credit advice image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $creditAdviceActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/credit_advice/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/credit_advice/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($creditAdviceTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalCreditAdvice($salesProposalID, $filePath, $userID);

            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            echo json_encode(['success' => false, 'message' => 'The sales proposal does not exists.']);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalAccessories
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalAccessories() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAccessoriesID = htmlspecialchars($_POST['sales_proposal_accessories_id'], ENT_QUOTES, 'UTF-8');
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $accessories = htmlspecialchars($_POST['accessories'], ENT_QUOTES, 'UTF-8');
        $cost = htmlspecialchars($_POST['accessories_cost'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalAccessoriesExist = $this->salesProposalModel->checkSalesProposalAccessoriesExist($salesProposalAccessoriesID);
        $total = $checkSalesProposalAccessoriesExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalAccessories($salesProposalAccessoriesID, $salesProposalID, $accessories, $cost, $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalAccessories($salesProposalID, $accessories, $cost, $userID);

            echo json_encode(['success' => true, 'insertRecord' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalForInitialApproval
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalForInitialApproval() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $inititialApprovingOfficer = $salesProposalDetails['initial_approving_officer'];
        $productType = $salesProposalDetails['product_type'];
        $productID = $salesProposalDetails['product_id'];
        $customerID = $salesProposalDetails['customer_id'];
        $companyID = $salesProposalDetails['company_id'];
        $comaker_id = $salesProposalDetails['comaker_id'] ?? null;
        $additional_maker_id = $salesProposalDetails['additional_maker_id'] ?? null;
        $comaker_id2 = $salesProposalDetails['comaker_id2'] ?? null;

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);

        $productDetails = $this->productModel->getProduct($productID);
        $productStatus = $productDetails['product_status'] ?? 'Draft';
        
        
        $approverDetails = $this->userModel->getContactByContactID($inititialApprovingOfficer);
        $approverEmail = $approverDetails['email'] ?? null;

        /*$forChangeEngine = $salesProposalDetails['for_change_engine'] ?? 'No';
        $newEngineStencil = $salesProposalDetails['new_engine_stencil'] ?? null;
        $clientstencilImage = !empty($newEngineStencil) ? '.' . $newEngineStencil : null;

        if($forChangeEngine == 'Yes' && (empty($newEngineStencil) || (!empty($newEngineStencil) && !file_exists($clientstencilImage)))){            
            echo json_encode(['success' => false, 'emptyStencil' => true]);
            exit;
        }*/

        $countSalesProposalWithApplication = $this->salesProposalModel->countSalesProposalWithApplication($salesProposalID, $productID)['total'] ?? 0;

        if(($productStatus == 'With Application' || $countSalesProposalWithApplication > 0) && $productType == 'Unit'){
            echo json_encode(['success' => false, 'withApplication' => true, 'productStatus' => $productDetails['product_status']]);
            exit;
        }

        if(!empty($comaker_id)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        if(!empty($additional_maker_id)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        if(!empty($comaker_id2)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        $countSalesProposalWithApplication = $this->salesProposalModel->countSalesProposalWithApplication($salesProposalID, $productID)['total'] ?? 0;

        if(($productStatus == 'With Application' || $countSalesProposalWithApplication > 0) && $productType == 'Unit'){
            echo json_encode(['success' => false, 'withApplication' => true, 'productStatus' => $productDetails['product_status']]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'For Initial Approval', '', $userID);
        $this->sendInitialApproval($approverEmail, $salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null, $companyID);
            
        echo json_encode(['success' => true]);
        exit;
    }

    public function confirmDeposit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $this->salesProposalModel->updateDepositStatus($salesProposalID, 'Confimed', '', $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }

    public function waiveDeposit() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $deposit_waive_reason = $_POST['deposit_waive_reason'];
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $this->salesProposalModel->updateDepositStatus($salesProposalID, 'Waived', $deposit_waive_reason, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: 
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalForReview() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $productType = $salesProposalDetails['product_type'];
        $productID = $salesProposalDetails['product_id'];
        $customerID = $salesProposalDetails['customer_id'];
        $companyID = $salesProposalDetails['company_id'];
        $client_confirmation = $salesProposalDetails['client_confirmation'];
        $comaker_confirmation = $salesProposalDetails['comaker_confirmation'];
        $transaction_type = $salesProposalDetails['transaction_type'];
        $comaker_id = $salesProposalDetails['comaker_id'] ?? null;
        $additional_maker_id = $salesProposalDetails['additional_maker_id'] ?? null;
        $comaker_id2 = $salesProposalDetails['comaker_id2'] ?? null;
        $no_deposit_approval = $salesProposalDetails['no_deposit_approval'] ?? null;

        $depositTotal = $this->salesProposalModel->getSalesProposalDepositAmountTotal($salesProposalID)['total'] ?? 0;
        

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);

        $productDetails = $this->productModel->getProduct($productID);        
        $productStatus = $productDetails['product_status'] ?? 'Draft';

        /*$forChangeEngine = $salesProposalDetails['for_change_engine'] ?? 'No';
        $newEngineStencil = $salesProposalDetails['new_engine_stencil'] ?? null;
        $clientstencilImage = !empty($newEngineStencil) ? '.' . $newEngineStencil : null;

        if($forChangeEngine == 'Yes' && (empty($newEngineStencil) || (!empty($newEngineStencil) && !file_exists($clientstencilImage)))){            
            echo json_encode(['success' => false, 'emptyStencil' => true]);
            exit;
        }*/

        if($productType == 'Fuel'){
            $diesel_fuel_quantity = $salesProposalDetails['diesel_fuel_quantity'] ?? 0;
            $regular_fuel_quantity = $salesProposalDetails['regular_fuel_quantity'] ?? 0;
            $premium_fuel_quantity = $salesProposalDetails['premium_fuel_quantity'] ?? 0;
            $fuel_total = $diesel_fuel_quantity + $regular_fuel_quantity + $premium_fuel_quantity;

            if(($fuel_total <= 1000 && $companyID != 1) || ($fuel_total > 1000 && $companyID != 8)){
                echo json_encode(['success' => false, 'incorrectCompany' => true]);
                exit;
            }
        }

        $salesProposalPricingComputationDetails = $this->salesProposalModel->getSalesProposalPricingComputation($salesProposalID);
        $outstanding_balance = $salesProposalPricingComputationDetails['outstanding_balance'] ?? 0;

        if($outstanding_balance == 0){
            echo json_encode(['success' => false, 'zeroBalance' => true]);
            exit;
        }

        if(empty($client_confirmation)){
            echo json_encode(['success' => false, 'clientConfirmation' => true]);
            exit;
        }

        if(empty($comaker_confirmation) && $transaction_type == 'Installment Sales'){
            echo json_encode(['success' => false, 'comakerConfirmation' => true]);
            exit;
        }

        if(!empty($comaker_id)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        if(!empty($additional_maker_id)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        if(!empty($comaker_id2)){
            $relation = $this->salesProposalModel->getComakerRelation($customerID, $comaker_id)['relation_id'] ?? null;

            if(empty($relation)){
                echo json_encode(['success' => false, 'comakerRelation' => true]);
                exit;
            }
        }

        if($productType == 'Unit' && $depositTotal == 0 && empty($no_deposit_approval)){
            echo json_encode(['success' => false, 'depositZero' => true]);
            exit;
        }

        $countSalesProposalWithApplication = $this->salesProposalModel->countSalesProposalWithApplication($salesProposalID, $productID)['total'] ?? 0;

        if(($productStatus == 'With Application' || $countSalesProposalWithApplication > 0) && $productType == 'Unit'){
            echo json_encode(['success' => false, 'withApplication' => true, 'productStatus' => $productDetails['product_status']]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'For Review', '', $userID);
        $this->sendForReview('', $salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalForCI
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalForCI() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
        
        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $customer_id = $salesProposalDetails['customer_id'] ?? null;
        $comaker_id = $salesProposalDetails['comaker_id'] ?? null;
        $additional_maker_id = $salesProposalDetails['additional_maker_id'] ?? null;
        $comaker_id2 = $salesProposalDetails['comaker_id2'] ?? null;

        if(!empty($customer_id)){
            $ciExist = $this->customerModel->checkCISalesProposalExist($salesProposalID, $customer_id)['total'] ?? 0;

            if($ciExist == 0){
                $this->customerModel->openCIReport($salesProposalID, $customer_id, 'No', $userID);  
            }  
        }

        if(!empty($comaker_id)){
            $ciExist = $this->customerModel->checkCISalesProposalExist($salesProposalID, $comaker_id)['total'] ?? 0;

            if($ciExist == 0){
                $this->customerModel->openCIReport($salesProposalID, $comaker_id, 'No', $userID);  
            }     
        }

        if(!empty($additional_maker_id)){
            $ciExist = $this->customerModel->checkCISalesProposalExist($salesProposalID, $additional_maker_id)['total'] ?? 0;

            if($ciExist == 0){
                $this->customerModel->openCIReport($salesProposalID, $additional_maker_id, 'No', $userID);
            }
        }

        if(!empty($comaker_id2)){
            $ciExist = $this->customerModel->checkCISalesProposalExist($salesProposalID, $comaker_id2)['total'] ?? 0;

            if($ciExist == 0){
                $this->customerModel->openCIReport($salesProposalID, $comaker_id2, 'No', $userID); 
            }   
        }

        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'For CI', '', $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagCIAsComplete
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagCIAsComplete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalCIStatus($salesProposalID, 'Completed', $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalInitialApproval
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalInitialApproval() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $initialApprovalRemarks = htmlspecialchars($_POST['initial_approval_remarks'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
        
        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
        $productType = $salesProposalDetails['product_type'];
        $productID = $salesProposalDetails['product_id'];
        $customerID = $salesProposalDetails['customer_id'];

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);

        $productDetails = $this->productModel->getProduct($productID);
        $productStatus = $productDetails['product_status'] ?? 'Draft';

        $allowedStatuses = ['For Sale', 'For Return', 'Rented'];

        $countSalesProposalWithApplication = $this->salesProposalModel->countSalesProposalWithApplication($salesProposalID, $productID)['total'] ?? 0;

        if ((!empty($productStatus) && !in_array($productStatus, $allowedStatuses, true) || $countSalesProposalWithApplication > 0) && $productType == 'Unit') {
            echo json_encode([
                'success' => false,
                'withApplication' => true,
                'productStatus' => $productStatus,
            ]);
            exit;
        }
        
        $approverDetails = $this->userModel->getContactByContactID($finalApprovingOfficer);
        $approverEmail = $approverDetails['email'];

        $checkApprovalCondition = $this->salesProposalModel->checkApprovalCondition($salesProposalID, 'Before Final Approval');
        $total = $checkApprovalCondition['total'] ?? 0;

        if($total == 0){
            $this->sendFinalApproval($approverEmail, $salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null);
        }
        
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'For Final Approval', $initialApprovalRemarks, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagChangeRequestAsComplete
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagChangeRequestAsComplete() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $this->salesProposalModel->updateSalesProposalChangeRequestStatus($salesProposalID, 'Completed', $userID);
        
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalFinalApproval
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalFinalApproval() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $finalApprovalRemarks = htmlspecialchars($_POST['final_approval_remarks'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
        $productType = $salesProposalDetails['product_type'];
        $productID = $salesProposalDetails['product_id'];
        $customerID = $salesProposalDetails['customer_id'];

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);

        $productDetails = $this->productModel->getProduct($productID);
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'Proceed', $finalApprovalRemarks, $userID);
        $this->sendProceed('', $salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalSetToDraft
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalSetToDraft() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $setToDraftReason = htmlspecialchars($_POST['set_to_draft_reason'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $sales_proposal_status = $salesProposalDetails['sales_proposal_status'] ?? 'Draft';

        
            
        if($sales_proposal_status == 'Draft' || $sales_proposal_status == 'Cancelled' || $sales_proposal_status == 'Rejected' || $sales_proposal_status == 'Released'){
            echo json_encode(['success' => false, 'message' => 'Cannot set to draft.']);
            exit;
        }

        if($sales_proposal_status != 'Draft' && $sales_proposal_status != 'Cancelled' && $sales_proposal_status != 'Rejected' && $sales_proposal_status != 'Released' && $sales_proposal_status != 'For Review' && $sales_proposal_status != 'For Initial Approval'){

            $setToDraftFileFileName = $_FILES['set_to_draft_file']['name'];
            $setToDraftFileFileSize = $_FILES['set_to_draft_file']['size'];
            $setToDraftFileFileError = $_FILES['set_to_draft_file']['error'];
            $setToDraftFileTempName = $_FILES['set_to_draft_file']['tmp_name'];
            $setToDraftFileFileExtension = explode('.', $setToDraftFileFileName);
            $setToDraftFileActualFileExtension = strtolower(end($setToDraftFileFileExtension));

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(17);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(17);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($setToDraftFileActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($setToDraftFileTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the sales proposal form.']);
                exit;
            }
            
            if($setToDraftFileFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($setToDraftFileFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The sales proposal file exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $setToDraftFileActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/set_to_draft_file/' . $salesProposalID . '/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/set_to_draft_file/' . $salesProposalID . '/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($setToDraftFileTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->updateSalesProposalSetToDraft($salesProposalID, $filePath, $userID);
            $this->salesProposalModel->insertSalesProposalSetToDraft(
                $salesProposalID, 
                $filePath, 
                $setToDraftReason, 
                $userID
            );
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'Draft', $setToDraftReason, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    public function salesProposalOtherDocument() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $document_name = $_POST['document_name'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $setToDraftFileFileName = $_FILES['other_document_file']['name'];
        $setToDraftFileFileSize = $_FILES['other_document_file']['size'];
        $setToDraftFileFileError = $_FILES['other_document_file']['error'];
        $setToDraftFileTempName = $_FILES['other_document_file']['tmp_name'];
        $setToDraftFileFileExtension = explode('.', $setToDraftFileFileName);
        $setToDraftFileActualFileExtension = strtolower(end($setToDraftFileFileExtension));

        
        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $clientsetToDraftFile = !empty($salesProposalDetails['other_document_file']) ? '.' . $salesProposalDetails['other_document_file'] : null;

       /* if(file_exists($clientsetToDraftFile)){
            if (!unlink($clientsetToDraftFile)) {
                echo json_encode(['success' => false, 'message' => 'Sales proposal file cannot be deleted due to an error.']);
                exit;
            }
        }*/

        $uploadSetting = $this->uploadSettingModel->getUploadSetting(17);
        $maxFileSize = $uploadSetting['max_file_size'];

        $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(17);
        $allowedFileExtensions = [];

        foreach ($uploadSettingFileExtension as $row) {
            $fileExtensionID = $row['file_extension_id'];
            $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
            $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
        }

        if (!in_array($setToDraftFileActualFileExtension, $allowedFileExtensions)) {
            $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
            echo json_encode($response);
            exit;
        }
        
        if(empty($setToDraftFileTempName)){
            echo json_encode(['success' => false, 'message' => 'Please choose the sales proposal form.']);
            exit;
        }
        
        if($setToDraftFileFileError){
            echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
            exit;
        }
        
        if($setToDraftFileFileSize > ($maxFileSize * 1048576)){
            echo json_encode(['success' => false, 'message' => 'The sales proposal file exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
            exit;
        }

        $fileName = $this->securityModel->generateFileName();
        $fileNew = $fileName . '.' . $setToDraftFileActualFileExtension;

        $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/other_document_file/';
        $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/other_document_file/' . $fileNew;
        $filePath = $directory . $fileNew;

        $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

        if(!$directoryChecker){
            echo json_encode(['success' => false, 'message' => $directoryChecker]);
            exit;
        }

        if(!move_uploaded_file($setToDraftFileTempName, $fileDestination)){
            echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
            exit;
        }

        $this->salesProposalModel->updateSalesProposalOtherDocument($salesProposalID, $document_name, $filePath, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalOnProcess
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalOnProcess() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'On-Process', '', $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalReadyForRelease
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalReadyForRelease() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $productID = $salesProposalDetails['product_id'];

        if(!empty($productID)){
            $jobOrders = $this->salesProposalModel->getJobOrderList($salesProposalID);

            foreach ($jobOrders as $row) {
                $sales_proposal_job_order_id  = $row['sales_proposal_job_order_id'];
                $job_order = $row['job_order'];
                $job_order = $row['job_order'];
                $contractor_id = $row['contractor_id'];
                $cost_markup = $row['cost_markup'];

                $contractorDetails = $this->contractorModel->getContractor($contractor_id);
                $contractor_name = $contractorDetails['contractor_name'] ?? null;

                $particulars = $contractor_name . ' - ' . $job_order;

                $this->productModel->insertProductExpense($productID, 'Contractor Report', $salesProposalNumber . ' - ' . $sales_proposal_job_order_id, $cost_markup, 'Repairs & Maintenance', $particulars, null, $userID);

                $this->salesProposalModel->updateJobOrderExpenseCreatedDate($sales_proposal_job_order_id, $userID);
            }

            $additionalJobOrders = $this->salesProposalModel->getAdditionalJobOrderList($salesProposalID);

            foreach ($additionalJobOrders as $row) {
                $sales_proposal_additional_job_order_id  = $row['sales_proposal_additional_job_order_id'];
                $job_order = $row['particulars'];
                $contractor_id = $row['contractor_id'];
                $job_order_number = $row['job_order_number'];
                $cost_markup = $row['cost_markup'];

                $contractorDetails = $this->contractorModel->getContractor($contractor_id);
                $contractor_name = $contractorDetails['contractor_name'] ?? null;

                $particulars = $contractor_name . ' - ' . $job_order_number . ' - ' . $job_order;

                $this->productModel->insertProductExpense($productID, 'Contractor Report', $salesProposalNumber . ' - ' . $sales_proposal_additional_job_order_id, $cost_markup, 'Repairs & Maintenance', $particulars, null, $userID);

                $this->salesProposalModel->updateAdditionalJobOrderExpenseCreatedDate($sales_proposal_additional_job_order_id, $userID);
            }
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'Ready For Release', '', $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalForDR
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalForDR() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $customerID = $salesProposalDetails['customer_id'];
        $productType = $salesProposalDetails['product_type'];
        $productID = $salesProposalDetails['product_id'];

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);

        $productDetails = $this->productModel->getProduct($productID);

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'For DR', '', $userID);
         $this->sendForDR($salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalAsReleased
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalAsReleased() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $releaseRemarks = htmlspecialchars($_POST['release_remarks'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $checkApprovalCondition = $this->salesProposalModel->checkApprovalCondition($salesProposalID, 'Before Release');
        $total = $checkApprovalCondition['total'] ?? 0;
    
        if($total > 0){
            echo json_encode(['success' => false, 'condition' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $productType = $salesProposalDetails['product_type'] ?? null;
        $productID = $salesProposalDetails['product_id'] ?? null;
        $companyID = $salesProposalDetails['company_id'] ?? null;
        $transactionType = $salesProposalDetails['transaction_type'] ?? null;
        $sales_proposal_number = $salesProposalDetails['sales_proposal_number'] ?? null;
        $diesel_fuel_quantity = $salesProposalDetails['diesel_fuel_quantity'] ?? 0;
        $regular_fuel_quantity = $salesProposalDetails['regular_fuel_quantity'] ?? 0;
        $premium_fuel_quantity = $salesProposalDetails['premium_fuel_quantity'] ?? 0;

        $productDetails = $this->productModel->getProduct($productID);
        $product_status = $productDetails['product_status'] ?? null;

        if($product_status == 'For Return'){
            echo json_encode(['success' => false, 'forReturn' =>  true]);
            exit;
        }

        if($productType == 'Fuel'){
            if($diesel_fuel_quantity > 0){
                $dieselQuantity = $this->partsModel->getParts(10611)['quantity'] ?? 0;

                if($diesel_fuel_quantity > $dieselQuantity){
                    echo json_encode(['success' => false, 'fuelQuantity' =>  true, 'dieselQuantity' => $dieselQuantity, 'requestedDieselQuantity' => $diesel_fuel_quantity]);
                    exit;
                }
            }

            if($premium_fuel_quantity > 0){
                $premiumQuantity = $this->partsModel->getParts(10612)['quantity'] ?? 0;

                if($premium_fuel_quantity > $premiumQuantity){
                    echo json_encode(['success' => false, 'fuelQuantity' =>  true, 'premiumQuantity' => $premiumQuantity, 'requestedPremiumQuantity' => $premium_fuel_quantity]);
                    exit;
                }
            }
            
            if($regular_fuel_quantity > 0){
                $regularQuantity = $this->partsModel->getParts(10613)['quantity'] ?? 0;

                if($regular_fuel_quantity > $regularQuantity){
                    echo json_encode(['success' => false, 'fuelQuantity' =>  true, 'regularQuantity' => $regularQuantity, 'requestedRegularQuantity' => $regular_fuel_quantity]);
                    exit;
                }
            }
        }

        $loanNumber = $salesProposalDetails['loan_number'] ?? null;

        if(empty($loanNumber)){
            $loanNumber = $this->systemSettingModel->getSystemSetting(7)['value'] + 1;
            $this->salesProposalModel->updateSalesProposalAsReleased($salesProposalID, $loanNumber, 'Released', $releaseRemarks, $userID);
            $this->systemSettingModel->updateSystemSettingValue(7, $loanNumber, $userID);
        }
        else{
            $this->salesProposalModel->updateSalesProposalAsReleased($salesProposalID, $loanNumber, 'Released', $releaseRemarks, $userID);
        }
        
        if($productType != 'Consignment'){
            if($transactionType == 'COD'){
                $transactionTypeCode = '1';
            }
            else if($transactionType == 'Installment Sales'){
                $transactionTypeCode = '2';
            }
            else{
                $transactionTypeCode = '3';
            }
    
            if($productType == 'Unit'){
                $productTypeCode = '1';
            }
            else if($productType == 'Fuel'){
                $productTypeCode = '8';
            }
            else if($productType == 'Parts'){
                $productTypeCode = '2';
            }
            else if($productType == 'Repair' || $productType == 'PMS'){
                $productTypeCode = '7';
            }
            else if($productType == 'Rental'){
                $productTypeCode = '6';
            }
            else if($productType == 'Brand New'){
                $productTypeCode = '2';
            }
            else if($productType == 'Refinancing'){
                $productTypeCode = '3';
            }
            else if($productType == 'Restructure'){
                $productTypeCode = '5';
            }
            else if($productType == 'Real Estate'){
                $productTypeCode = '4';
            }
            else{
                $productTypeCode = '';
            }

            if($companyID == 8) {
                $companyID = 1;
            }
            
            $this->salesProposalModel->create_journal_entry($loanNumber, $companyID, $transactionTypeCode, $productType, $productTypeCode, $salesProposalID, $productID, date('Y-m-d'), $userID);
        }

        if($productType == 'Unit' || $productType == 'Rental' || $productType == 'Consignment'){
            if($productType == 'Unit'){
                $particulars = 'Sold';
                $status = 'Sold';
                $expense_type = 'Sold';
            }
            else if($productType == 'Consignment'){
                $particulars = 'Consigned';
                $status = 'Consigned';
                $expense_type = 'Consigned';
            }
            else{
                $particulars = 'Rented';
                $status = 'Rented';
                $expense_type = 'Rented';
            }

            $this->productModel->insertProductExpense($productID, '', $loanNumber, 0, $expense_type, $particulars, date('Y-m-d'), $userID);
            $this->productModel->updateProductStatus($productID, $status, '', '', '', $userID);
        }

        if($productType == 'Fuel'){
            if($diesel_fuel_quantity > 0){
                $this->partsModel->updateFuelQuantity(10611, $diesel_fuel_quantity);
            }

            if($premium_fuel_quantity > 0){
                $this->partsModel->updateFuelQuantity(10612, $premium_fuel_quantity);
            }
            
            if($regular_fuel_quantity > 0){
                $this->partsModel->updateFuelQuantity(10613, $regular_fuel_quantity);
            }
        }

        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalCancel
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalCancel() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $cancellationReason = htmlspecialchars($_POST['cancellation_reason'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'Cancelled', $cancellationReason, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function tagSalesProposalCIRecommendation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $ci_verification = htmlspecialchars($_POST['ci_verification'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalCIRecommendation($salesProposalID, $ci_verification);

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
        $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
        $customerID = $salesProposalDetails['customer_id'];

        $customerDetails = $this->customerModel->getPersonalInformation($customerID);
        $customerName = strtoupper($customerDetails['file_as'] ?? null);
        
        $this->sendCIReportEvaluated($salesProposalNumber, $customerName);
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesProposalReject
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesProposalReject() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $rejectionReason = htmlspecialchars($_POST['rejection_reason'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSalesProposalStatus($salesProposalID, $contactID, 'Rejected', $rejectionReason, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: tagSalesInstallmentApprove
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function tagSalesInstallmentApprove() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $installmentSalesApprovalRemarks = htmlspecialchars($_POST['installment_sales_approval_remarks'], ENT_QUOTES, 'UTF-8');
        $termLength = htmlspecialchars($_POST['term_length_2'], ENT_QUOTES, 'UTF-8');
        $addOnCharge = htmlspecialchars($_POST['add_on_charge_2'], ENT_QUOTES, 'UTF-8');
        $nominalDiscount = htmlspecialchars($_POST['nominal_discount_2'], ENT_QUOTES, 'UTF-8');
        $interestRate = htmlspecialchars($_POST['interest_rate_2'], ENT_QUOTES, 'UTF-8');
        $downpayment = htmlspecialchars($_POST['downpayment_2'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->updateSaleProposalValues($salesProposalID, $termLength, $addOnCharge, $nominalDiscount, $interestRate, $downpayment, $userID);
        $this->salesProposalModel->updateSalesInstallmentStatus($salesProposalID, 'Approved', $installmentSalesApprovalRemarks, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalJobOrder
    # Description: 
    # Updates the existing sales proposal job order if it exists; otherwise, inserts a new sales proposal job order.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_job_order_id'], ENT_QUOTES, 'UTF-8');
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $jobOrder = htmlspecialchars($_POST['job_order'], ENT_QUOTES, 'UTF-8');
        $cost = htmlspecialchars($_POST['job_order_cost'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalJobOrderExist = $this->salesProposalModel->checkSalesProposalJobOrderExist($salesProposalJobOrderID);
        $total = $checkSalesProposalJobOrderExist['total'] ?? 0;
    
        if ($total > 0) {
            $approvalDocumentFileName = $_FILES['approval_document']['name'];
            $approvalDocumentFileSize = $_FILES['approval_document']['size'];
            $approvalDocumentFileError = $_FILES['approval_document']['error'];
            $approvalDocumentTempName = $_FILES['approval_document']['tmp_name'];
            $approvalDocumentFileExtension = explode('.', $approvalDocumentFileName);
            $approvalDocumentActualFileExtension = strtolower(end($approvalDocumentFileExtension));

            if(!empty($approvalDocumentTempName)){
                $salesProposalDetails = $this->salesProposalModel->getSalesProposalJobOrder($salesProposalJobOrderID);
                $clientapprovalDocument = !empty($salesProposalDetails['approval_document']) ? '.' . $salesProposalDetails['approval_document'] : null;
        
                if(file_exists($clientapprovalDocument)){
                    if (!unlink($clientapprovalDocument)) {
                        echo json_encode(['success' => false, 'message' => 'Approval document cannot be deleted due to an error.']);
                        exit;
                    }
                }

                $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
                $maxFileSize = $uploadSetting['max_file_size'];

                $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
                $allowedFileExtensions = [];

                foreach ($uploadSettingFileExtension as $row) {
                    $fileExtensionID = $row['file_extension_id'];
                    $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                    $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
                }

                if (!in_array($approvalDocumentActualFileExtension, $allowedFileExtensions)) {
                    $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                    echo json_encode($response);
                    exit;
                }
                
                if($approvalDocumentFileError){
                    echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                    exit;
                }
                
                if($approvalDocumentFileSize > ($maxFileSize * 1048576)){
                    echo json_encode(['success' => false, 'message' => 'The approval document exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                    exit;
                }

                $fileName = $this->securityModel->generateFileName();
                $fileNew = $fileName . '.' . $approvalDocumentActualFileExtension;

                $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/job_order_approval_document/';
                $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/job_order_approval_document/' . $fileNew;
                $filePath = $directory . $fileNew;

                $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

                if(!$directoryChecker){
                    echo json_encode(['success' => false, 'message' => $directoryChecker]);
                    exit;
                }

                if(!move_uploaded_file($approvalDocumentTempName, $fileDestination)){
                    echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                    exit;
                }

                
                $this->salesProposalModel->updateSalesProposalJobOrderApprovalDocument($salesProposalJobOrderID, $filePath, $userID);
            }
            
            $this->salesProposalModel->updateSalesProposalJobOrder($salesProposalJobOrderID, $salesProposalID, $jobOrder, $cost, $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
        else {
            $approvalDocumentFileName = $_FILES['approval_document']['name'];
            $approvalDocumentFileSize = $_FILES['approval_document']['size'];
            $approvalDocumentFileError = $_FILES['approval_document']['error'];
            $approvalDocumentTempName = $_FILES['approval_document']['tmp_name'];
            $approvalDocumentFileExtension = explode('.', $approvalDocumentFileName);
            $approvalDocumentActualFileExtension = strtolower(end($approvalDocumentFileExtension));

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($approvalDocumentActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
            
            if(empty($approvalDocumentTempName)){
                echo json_encode(['success' => false, 'message' => 'Please choose the approval document.']);
                exit;
            }
            
            if($approvalDocumentFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
            
            if($approvalDocumentFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The approval document exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $approvalDocumentActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/job_order_approval_document/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/job_order_approval_document/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($approvalDocumentTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }

            $this->salesProposalModel->insertSalesProposalJobOrder($salesProposalID, $jobOrder, $cost, $filePath, $userID);

            echo json_encode(['success' => true, 'insertRecord' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalAdditionalJobOrder
    # Description: 
    # Updates the existing sales proposal job order if it exists; otherwise, inserts a new sales proposal job order.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalAdditionalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAdditionalJobOrderID = htmlspecialchars($_POST['sales_proposal_additional_job_order_id'], ENT_QUOTES, 'UTF-8');
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $jobOrderNumber = htmlspecialchars($_POST['job_order_number'], ENT_QUOTES, 'UTF-8');
        $jobOrderDate = $this->systemModel->checkDate('empty', $_POST['job_order_date'], '', 'Y-m-d', '');
        $particulars = htmlspecialchars($_POST['particulars'], ENT_QUOTES, 'UTF-8');
        $cost = htmlspecialchars($_POST['additional_job_order_cost'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalAdditionalJobOrderExist = $this->salesProposalModel->checkSalesProposalAdditionalJobOrderExist($salesProposalAdditionalJobOrderID);
        $total = $checkSalesProposalAdditionalJobOrderExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalAdditionalJobOrder($salesProposalAdditionalJobOrderID, $salesProposalID, $jobOrderNumber, $jobOrderDate, $particulars, $cost, $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalAdditionalJobOrder($salesProposalID, $jobOrderNumber, $jobOrderDate, $particulars, $cost, $userID);

            echo json_encode(['success' => true, 'insertRecord' => true]);
            exit;
        }
    }

    public function saveSalesProposalCondition() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $sales_proposal_condition_id = htmlspecialchars($_POST['sales_proposal_condition_id'], ENT_QUOTES, 'UTF-8');
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $condition_type = $_POST['condition_type'];
        $approval_condition = $_POST['approval_condition'];
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $checkSalesProposalConditionExist = $this->salesProposalModel->checkSalesProposalConditionExist($sales_proposal_condition_id);
        $total = $checkSalesProposalConditionExist['total'] ?? 0;

        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalCondition($sales_proposal_condition_id, $approval_condition, $condition_type, $userID);
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalCondition($salesProposalID, $approval_condition, $condition_type, $userID);

            echo json_encode(['success' => true, 'insertRecord' => true]);
            exit;
        }
    }

    public function deleteSalesProposalCondition() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalConditionID = htmlspecialchars($_POST['sales_proposal_condition_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $this->salesProposalModel->deleteSalesProposalCondition($salesProposalConditionID);

        echo json_encode(['success' => true]);
        exit;
    }
    public function completeSalesProposalCondition() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalConditionID = htmlspecialchars($_POST['sales_proposal_condition_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $this->salesProposalModel->updateSalesProposalConditionAsComplete($salesProposalConditionID, $userID);

        $salesProposalConditionDetails = $this->salesProposalModel->getSalesProposalCondition($salesProposalConditionID);
        $salesProposalID = $salesProposalConditionDetails['sales_proposal_id'];

        $checkApprovalCondition = $this->salesProposalModel->checkApprovalCondition($salesProposalID, 'Before Final Approval');
        $total = $checkApprovalCondition['total'] ?? 0;
    
        if($total == 0){
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $salesProposalStatus = $salesProposalDetails['sales_proposal_status'];

            if($salesProposalStatus == 'For Final Approval'){
                $salesProposalNumber = $salesProposalDetails['sales_proposal_number'];
                $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
                $productType = $salesProposalDetails['product_type'];
                $productID = $salesProposalDetails['product_id'];
                $customerID = $salesProposalDetails['customer_id'];

                $customerDetails = $this->customerModel->getPersonalInformation($customerID);
                $customerName = strtoupper($customerDetails['file_as'] ?? null);

                $productDetails = $this->productModel->getProduct($productID);
                
                $approverDetails = $this->userModel->getContactByContactID($finalApprovingOfficer);
                $approverEmail = $approverDetails['email'];
                
                $this->sendFinalApproval($approverEmail, $salesProposalNumber, $customerName, $productType, $productDetails['stock_number'] ?? null);
            }
        }

        echo json_encode(['success' => true]);
        exit;
    }
    public function waiveSalesProposalCondition() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalConditionID = htmlspecialchars($_POST['sales_proposal_condition_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $this->salesProposalModel->updateSalesProposalConditionAsWaived($salesProposalConditionID, $userID);

        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalPricingComputation
    # Description: 
    # Updates the existing sales proposal pricing computation if it exists; otherwise, inserts a new sales proposal pricing computation.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalPricingComputation() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $deliverPrice = str_replace(',', '', $_POST['delivery_price']);
        $nominalDiscount = str_replace(',', '', $_POST['nominal_discount']);
        $addOnCharge = str_replace(',', '', $_POST['add_on_charge']);
        $costOfAccessories = str_replace(',', '', $_POST['cost_of_accessories']);
        $reconditioningCost = str_replace(',', '', $_POST['reconditioning_cost']);
        $subtotal = str_replace(',', '', $_POST['subtotal']);
        $downpayment = str_replace(',', '', $_POST['downpayment']);
        $outstandingBalance = str_replace(',', '', $_POST['outstanding_balance']);
        $amountFinanced = str_replace(',', '', $_POST['amount_financed']);
        $pnAmount = str_replace(',', '', $_POST['pn_amount']);
        $repaymentAmount = str_replace(',', '', $_POST['repayment_amount']);
        $interestRate = str_replace(',', '', $_POST['interest_rate']);
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $totalDeliveryPrice = ($deliverPrice + $addOnCharge) - $nominalDiscount;
    
        $checkSalesProposalPricingComputationExist = $this->salesProposalModel->checkSalesProposalPricingComputationExist($salesProposalID);
        $total = $checkSalesProposalPricingComputationExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalPricingComputation($salesProposalID, $deliverPrice, $costOfAccessories, $reconditioningCost, $subtotal, $downpayment, $outstandingBalance, $amountFinanced, $pnAmount, $repaymentAmount, $interestRate, $nominalDiscount, $totalDeliveryPrice, $addOnCharge, $userID);
            
            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalPricingComputation($salesProposalID, $deliverPrice, $costOfAccessories, $reconditioningCost, $subtotal, $downpayment, $outstandingBalance, $amountFinanced, $pnAmount, $repaymentAmount, $interestRate, $nominalDiscount, $totalDeliveryPrice, $addOnCharge, $userID);

            echo json_encode(['success' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalOtherCharges
    # Description: 
    # Updates the existing sales proposal other charges if it exists; otherwise, inserts a new sales proposal other charges.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalOtherCharges() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $insuranceCoverage = str_replace(',', '', $_POST['insurance_coverage']);
        $insurancePremium = str_replace(',', '', $_POST['insurance_premium']);
        $handlingFee = str_replace(',', '', $_POST['handling_fee']);
        $transferFee = str_replace(',', '', $_POST['transfer_fee']);
        $registrationFee = str_replace(',', '', $_POST['registration_fee']);
        $docStampTax = str_replace(',', '', $_POST['doc_stamp_tax']);
        $transactionFee = str_replace(',', '', $_POST['transaction_fee']);

       $insurancePremiumDiscount = (float) str_replace(',', '', $_POST['insurance_premium_discount'] ?? 0);
        $insurancePremiumSubtotal = (float) $insurancePremium - $insurancePremiumDiscount;

        $handlingFeeDiscount = (float) str_replace(',', '', $_POST['handling_fee_discount'] ?? 0);
        $handlingFeeSubtotal = (float) $handlingFee - $handlingFeeDiscount;

        $transferFeeDiscount = (float) str_replace(',', '', $_POST['transfer_fee_discount'] ?? 0);
        $transferFeeSubtotal = (float) $transferFee - $transferFeeDiscount;

        $docStampTaxDiscount = (float) str_replace(',', '', $_POST['doc_stamp_tax_discount'] ?? 0);
        $docStampTaxSubtotal = (float) $docStampTax - $docStampTaxDiscount;

        $transactionFeeDiscount = (float) str_replace(',', '', $_POST['transaction_fee_discount'] ?? 0);
        $transactionFeeSubtotal = (float) $transactionFee - $transactionFeeDiscount;


        $totalOtherCharges = $insurancePremiumSubtotal + $handlingFeeSubtotal + $transferFeeSubtotal + $docStampTaxSubtotal + $transactionFeeSubtotal + $registrationFee;

        if($insurancePremiumSubtotal < 0 || $handlingFeeSubtotal < 0 || $transferFeeSubtotal < 0 || $docStampTaxSubtotal < 0 || $transactionFeeSubtotal < 0 || $registrationFee < 0){
            echo json_encode(['success' => false, 'negativeAmount' => true]);
            exit;
        }
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalPricingOtherChargesExist = $this->salesProposalModel->checkSalesProposalPricingOtherChargesExist($salesProposalID);
        $total = $checkSalesProposalPricingOtherChargesExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalOtherCharges($salesProposalID, $insuranceCoverage, $insurancePremium, $handlingFee, $transferFee, $registrationFee, $docStampTax, $transactionFee, $totalOtherCharges, $insurancePremiumDiscount, $insurancePremiumSubtotal, $handlingFeeDiscount, $handlingFeeSubtotal, $transferFeeDiscount, $transferFeeSubtotal, $docStampTaxDiscount, $docStampTaxSubtotal, $transactionFeeDiscount, $transactionFeeSubtotal, $userID);
            
            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalOtherCharges($salesProposalID, $insuranceCoverage, $insurancePremium, $handlingFee, $transferFee, $registrationFee, $docStampTax, $transactionFee, $totalOtherCharges, $insurancePremiumDiscount, $insurancePremiumSubtotal, $handlingFeeDiscount, $handlingFeeSubtotal, $transferFeeDiscount, $transferFeeSubtotal, $docStampTaxDiscount, $docStampTaxSubtotal, $transactionFeeDiscount, $transactionFeeSubtotal, $userID);

            echo json_encode(['success' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalOtherProductDetails
    # Description: 
    # Updates the existing sales proposal other charges if it exists; otherwise, inserts a new sales proposal other charges.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalOtherProductDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $yearModel = htmlspecialchars($_POST['year_model'], ENT_QUOTES, 'UTF-8');
        $crNo = htmlspecialchars($_POST['cr_no'], ENT_QUOTES, 'UTF-8');
        $mvFileNo = htmlspecialchars($_POST['mv_file_no'], ENT_QUOTES, 'UTF-8');
        $make = htmlspecialchars($_POST['make'], ENT_QUOTES, 'UTF-8');
        $releaseTo = htmlspecialchars($_POST['release_to'], ENT_QUOTES, 'UTF-8');
        $productDescription = $_POST['product_description'];
        $drNumber = htmlspecialchars($_POST['dr_number'], ENT_QUOTES, 'UTF-8');
        $series = htmlspecialchars($_POST['series'], ENT_QUOTES, 'UTF-8');
        $issued_by = htmlspecialchars($_POST['issued_by'], ENT_QUOTES, 'UTF-8');
        $mortgagee = htmlspecialchars($_POST['mortgagee'], ENT_QUOTES, 'UTF-8');
        $businessStyle = $_POST['business_style'];
        $invoice_number = $_POST['invoice_number'];
        $assured = $_POST['assured'];
        $si = $_POST['si'];
        $di = $_POST['di'];
        $startDate = $this->systemModel->checkDate('empty', $_POST['actual_start_date'], '', 'Y-m-d', '');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalOtherProductDetailsExist = $this->salesProposalModel->checkSalesProposalOtherProductDetailsExist($salesProposalID);
        $total = $checkSalesProposalOtherProductDetailsExist['total'] ?? 0;

        $this->salesProposalModel->updateSalesProposalActualStartDate($salesProposalID, $drNumber, $releaseTo, $startDate, $userID);
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalOtherProductDetails($salesProposalID, $yearModel, $crNo, $mvFileNo, $make, $productDescription, $businessStyle, $si, $di, $invoice_number, $series, $issued_by, $mortgagee, $assured, $userID);
            
            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalOtherProductDetails($salesProposalID, $yearModel, $crNo, $mvFileNo, $make, $productDescription, $businessStyle, $si, $di, $invoice_number, $series, $issued_by, $mortgagee, $assured, $userID);

            echo json_encode(['success' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalRenewalAmount
    # Description: 
    # Updates the existing sales proposal other charges if it exists; otherwise, inserts a new sales proposal other charges.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalRenewalAmount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $registrationSecondYear = str_replace(',', '', $_POST['registration_second_year']);
            $registrationThirdYear = str_replace(',', '', $_POST['registration_third_year']);
            $registrationFourthYear = str_replace(',', '', $_POST['registration_fourth_year']);
            $insuranceCoverageSecondYear = str_replace(',', '', $_POST['insurance_coverage_second_year']);
            $insuranceCoverageThirdYear = str_replace(',', '', $_POST['insurance_coverage_third_year']);
            $insuranceCoverageFourthYear = str_replace(',', '', $_POST['insurance_coverage_fourth_year']);
            $insurancePremiumSecondYear = str_replace(',', '', $_POST['insurance_premium_second_year']);
            $insurancePremiumThirdYear = str_replace(',', '', $_POST['insurance_premium_third_year']);
            $insurancePremiumFourthYear = str_replace(',', '', $_POST['insurance_premium_fourth_year']);
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalRenewalAmountExist = $this->salesProposalModel->checkSalesProposalRenewalAmountExist($salesProposalID);
        $total = $checkSalesProposalRenewalAmountExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalRenewalAmount($salesProposalID, $registrationSecondYear, $registrationThirdYear, $registrationFourthYear, $insuranceCoverageSecondYear, $insuranceCoverageThirdYear, $insuranceCoverageFourthYear, $insurancePremiumSecondYear, $insurancePremiumThirdYear, $insurancePremiumFourthYear, $userID);
            
            echo json_encode(['success' => true]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalRenewalAmount($salesProposalID, $registrationSecondYear, $registrationThirdYear, $registrationFourthYear, $insuranceCoverageSecondYear, $insuranceCoverageThirdYear, $insuranceCoverageFourthYear, $insurancePremiumSecondYear, $insurancePremiumThirdYear, $insurancePremiumFourthYear, $userID);

            echo json_encode(['success' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------
    
    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalDepositAmount
    # Description: 
    # Updates the existing sales proposal deposit amount if it exists; otherwise, inserts a new sales proposal deposit amount.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalDepositAmount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalDepositAmountID = htmlspecialchars($_POST['sales_proposal_deposit_amount_id'], ENT_QUOTES, 'UTF-8');
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $depositDate = $this->systemModel->checkDate('empty', $_POST['deposit_date'], '', 'Y-m-d', '');
        $referenceNumber = htmlspecialchars($_POST['reference_number'], ENT_QUOTES, 'UTF-8');
        $depositAmount = htmlspecialchars($_POST['deposit_amount'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalDepositAmountExist = $this->salesProposalModel->checkSalesProposalDepositAmountExist($salesProposalDepositAmountID);
        $total = $checkSalesProposalDepositAmountExist['total'] ?? 0;
    
        if ($total > 0) {
            $this->salesProposalModel->updateSalesProposalDepositAmount($salesProposalDepositAmountID, $salesProposalID, $depositDate, $referenceNumber, $depositAmount, $userID);
            
            echo json_encode(['success' => true, 'insertRecord' => false]);
            exit;
        } 
        else {
            $this->salesProposalModel->insertSalesProposalDepositAmount($salesProposalID, $depositDate, $referenceNumber, $depositAmount, $userID);

            echo json_encode(['success' => true, 'insertRecord' => true]);
            exit;
        }
    }
    # -------------------------------------------------------------
    
    # -------------------------------------------------------------
    #
    # Function: saveSalesProposalPDCManualInput
    # Description: 
    # Updates the existing sales proposal deposit amount if it exists; otherwise, inserts a new sales proposal deposit amount.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function saveSalesProposalPDCManualInput() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $paymentFrequency = htmlspecialchars($_POST['pdc_payment_frequency'], ENT_QUOTES, 'UTF-8');
        $accountNumber = htmlspecialchars($_POST['account_number'], ENT_QUOTES, 'UTF-8');
        $paymentFor = htmlspecialchars($_POST['payment_for'], ENT_QUOTES, 'UTF-8');
        $bankBranch = htmlspecialchars($_POST['bank_branch'], ENT_QUOTES, 'UTF-8');
        $noOfPayments = htmlspecialchars($_POST['no_of_payments'], ENT_QUOTES, 'UTF-8');
        $firstCheckNumber = htmlspecialchars($_POST['first_check_number'], ENT_QUOTES, 'UTF-8');
        $firstCheckDate = $this->systemModel->checkDate('empty', $_POST['first_check_date'], '', 'Y-m-d', '');
        $amountDue = htmlspecialchars($_POST['amount_due'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        for ($i = 0; $i < $noOfPayments; $i++) {
            $dueDate = $this->calculateDueDate($firstCheckDate, $paymentFrequency, $i);

            if($i > 0){
                $firstCheckNumber = $firstCheckNumber + 1;
            }

            $this->salesProposalModel->insertSalesProposalManualPDCInput($salesProposalID, $accountNumber, $bankBranch, $dueDate, $firstCheckNumber, $paymentFor, $amountDue, $userID);
        }
    
        echo json_encode(['success' => true, 'insertRecord' => true]);
        exit;
    }
    # -------------------------------------------------------------

    private function calculateDueDate($startDate, $frequency, $iteration) {
        $date = new DateTime($startDate);
    
        switch ($frequency) {
            case 'Monthly':
                // Check if the start date is the last day of the month
                $lastDayOfMonth = $date->format('t'); // Get last day of the month
                if ($date->format('d') == $lastDayOfMonth) {
                    for ($i = 0; $i < $iteration; $i++) {
                        $date->modify('last day of next month');
                    }
                } else {
                    $date->modify("+$iteration months");
                }
                break;
    
            case 'Yearly':
                $year = (int) $date->format('Y');
                $month = (int) $date->format('m');
                $day = (int) $date->format('d');
    
                // Add years
                $year += $iteration;
    
                // Handle leap year case for Feb 29
                if ($month == 2 && $day == 29 && !checkdate(2, 29, $year)) {
                    $day = 28; // Move to Feb 28 if not a leap year
                }
    
                $date->setDate($year, $month, $day);
                break;
    
            case 'Daily':
                $date->modify("+$iteration days");
                break;
    
            default:
                break;
        }
    
        // If due date falls on a weekend, move it to the next Monday
        $dayOfWeek = $date->format('N'); // 6 = Saturday, 7 = Sunday
        if ($dayOfWeek == 6) {
            $date->modify('+2 days'); // Move to Monday
        } elseif ($dayOfWeek == 7) {
            $date->modify('+1 day'); // Move to Monday
        }
    
        return $date->format('Y-m-d');
    }
    
    private function calculateDueDate2($startDate, $frequency, $iteration, $termType, $term) {
        $date = new DateTime($startDate);
    
        switch ($frequency) {
            case 'Monthly':
                $lastDayOfMonth = $date->format('t');
                $day = (int) $date->format('d');
                $month = (int) $date->format('m');
    
                // Check if the current date is the last day of the month
                if ($day == $lastDayOfMonth && !in_array($month, [4, 6, 9, 11])) {
                    for ($i = 0; $i < $iteration; $i++) {
                        $date->modify('last day of next month');
                    }
                } else {
                    $date->modify("+". $iteration ." months");
                }
                break;
    
            case 'Yearly':
                $year = (int) $date->format('Y');
                $month = (int) $date->format('m');
                $day = (int) $date->format('d');
    
                $year += $iteration;
                if ($month == 2 && $day == 29 && !checkdate(2, 29, $year)) {
                    $day = 28;
                }
    
                $date->setDate($year, $month, $day);
                break;
    
            case 'Semi-Annual':
                $date->modify("+". ($iteration * 6). " months");
                break;

            case 'Quarterly':
                $date->modify("+$iteration months")->modify('+2 months');
                break;
    
            case 'Daily':
                $date->modify("+$iteration days");
                break;
    
            case 'Lumpsum':
                if($termType == 'Months'){
                    $date->modify("+$term months");
                }
                else{
                    $date->modify("+$term days");
                }
                break; // Added missing break statement to prevent fall-through
    
            default:
                break;
        }
    
        // Weekend Adjustment
        $dayOfWeek = $date->format('N');
        if ($dayOfWeek == 6) {
            $date->modify('+2 days'); // Move to Monday
        } elseif ($dayOfWeek == 7) {
            $date->modify('+1 day'); // Move to Monday
        }
    
        return $date->format('Y-m-d');
    }    
    
    # -------------------------------------------------------------
    #   Delete methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteSalesProposalAccessories
    # Description: 
    # Delete the sales proposal accessories if it exists; otherwise, return an error message.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function deleteSalesProposalAccessories() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAccessoriesID = htmlspecialchars($_POST['sales_proposal_accessories_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalAccessoriesExist = $this->salesProposalModel->checkSalesProposalAccessoriesExist($salesProposalAccessoriesID);
        $total = $checkSalesProposalAccessoriesExist['total'] ?? 0;

        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalAccessories($salesProposalAccessoriesID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteSalesProposalJobOrder
    # Description: 
    # Delete the sales proposal accessories if it exists; otherwise, return an error message.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function deleteSalesProposalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_job_order_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalJobOrderExist = $this->salesProposalModel->checkSalesProposalJobOrderExist($salesProposalJobOrderID);
        $total = $checkSalesProposalJobOrderExist['total'] ?? 0;

        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalJobOrder($salesProposalJobOrderID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    public function deleteSalesProposalOtherDocument() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $sales_proposal_other_document_id = htmlspecialchars($_POST['sales_proposal_other_document_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalOtherDocument($sales_proposal_other_document_id);
            
        echo json_encode(['success' => true]);
        exit;
    }
    public function deleteSalesProposalPMSParts() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $sales_proposal_requested_parts_id = htmlspecialchars($_POST['sales_proposal_requested_parts_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalPMSParts($sales_proposal_requested_parts_id);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteSalesProposalAdditionalJobOrder
    # Description: 
    # Delete the sales proposal accessories if it exists; otherwise, return an error message.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function deleteSalesProposalAdditionalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAdditionalJobOrderID = htmlspecialchars($_POST['sales_proposal_additional_job_order_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalAdditionalJobOrderExist = $this->salesProposalModel->checkSalesProposalAdditionalJobOrderExist($salesProposalAdditionalJobOrderID);
        $total = $checkSalesProposalAdditionalJobOrderExist['total'] ?? 0;

        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalAdditionalJobOrder($salesProposalAdditionalJobOrderID);
            
        echo json_encode(['success' => true]);
        exit;
    }

    public function saveAdditionalJobOrderProgress() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAdditionalJobOrderID = htmlspecialchars($_POST['sales_proposal_additional_job_order_id'], ENT_QUOTES, 'UTF-8');    
        $progress = htmlspecialchars($_POST['additional_job_order_progress'], ENT_QUOTES, 'UTF-8');
        $company_id = htmlspecialchars($_POST['additional_job_order_company_id'], ENT_QUOTES, 'UTF-8');
        $cost = htmlspecialchars($_POST['additional_job_order_cost'], ENT_QUOTES, 'UTF-8');
        $additionalJobCost = htmlspecialchars($_POST['additional_job_cost'], ENT_QUOTES, 'UTF-8');
        $contractor_id = htmlspecialchars($_POST['additional_job_order_contractor_id'], ENT_QUOTES, 'UTF-8');
        $work_center_id = htmlspecialchars($_POST['additional_job_order_work_center_id'], ENT_QUOTES, 'UTF-8');
        $backjob = htmlspecialchars($_POST['additional_job_order_backjob'], ENT_QUOTES, 'UTF-8');
        $completionDate = $this->systemModel->checkDate('empty', $_POST['additional_job_order_completion_date'], '', 'Y-m-d', '');
        $additional_job_order_planned_start_date = $this->systemModel->checkDate('empty', $_POST['additional_job_order_planned_start_date'], '', 'Y-m-d', '');
        $additional_job_order_planned_finish_date = $this->systemModel->checkDate('empty', $_POST['additional_job_order_planned_finish_date'], '', 'Y-m-d', '');
        $additional_ob_order_date_started = $this->systemModel->checkDate('empty', $_POST['additional_job_order_date_started'], '', 'Y-m-d', '');
        $additional_job_order_remarks = htmlspecialchars($_POST['additional_job_order_remarks'], ENT_QUOTES, 'UTF-8');
        

        if($progress < 100){
            $completionDate = null;
        }
        
        $approvalDocumentFileName = $_FILES['approval_document']['name'];
        $approvalDocumentFileSize = $_FILES['approval_document']['size'];
        $approvalDocumentFileError = $_FILES['approval_document']['error'];
        $approvalDocumentTempName = $_FILES['approval_document']['tmp_name'];
        $approvalDocumentFileExtension = explode('.', $approvalDocumentFileName);
        $approvalDocumentActualFileExtension = strtolower(end($approvalDocumentFileExtension));

        if(!empty($approvalDocumentTempName)){
            $salesProposalDetails = $this->salesProposalModel->getSalesProposalAdditionalJobOrder($salesProposalAdditionalJobOrderID);
            $clientapprovalDocument = !empty($salesProposalDetails['approval_document']) ? '.' . $salesProposalDetails['approval_document'] : null;
        
            if(file_exists($clientapprovalDocument)){
                if (!unlink($clientapprovalDocument)) {
                    echo json_encode(['success' => false, 'message' => 'Approval document cannot be deleted due to an error.']);
                    exit;
                }
            }

            $uploadSetting = $this->uploadSettingModel->getUploadSetting(15);
            $maxFileSize = $uploadSetting['max_file_size'];

            $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(15);
            $allowedFileExtensions = [];

            foreach ($uploadSettingFileExtension as $row) {
                $fileExtensionID = $row['file_extension_id'];
                $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
                $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
            }

            if (!in_array($approvalDocumentActualFileExtension, $allowedFileExtensions)) {
                $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
                echo json_encode($response);
                exit;
            }
                
            if($approvalDocumentFileError){
                echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
                exit;
            }
                
            if($approvalDocumentFileSize > ($maxFileSize * 1048576)){
                echo json_encode(['success' => false, 'message' => 'The approval document exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
                exit;
            }

            $fileName = $this->securityModel->generateFileName();
            $fileNew = $fileName . '.' . $approvalDocumentActualFileExtension;

            $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/additional_job_order_approval_document/';
            $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/additional_job_order_approval_document/' . $fileNew;
            $filePath = $directory . $fileNew;

            $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

            if(!$directoryChecker){
                echo json_encode(['success' => false, 'message' => $directoryChecker]);
                exit;
            }

            if(!move_uploaded_file($approvalDocumentTempName, $fileDestination)){
                echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
                exit;
            }
 
            $this->salesProposalModel->updateSalesProposalAdditionalJobOrderApprovalDocument($salesProposalAdditionalJobOrderID, $filePath, $userID);
        }
    
        $this->salesProposalModel->updateSalesProposalAdditionalJobOrderProgress($salesProposalAdditionalJobOrderID, $cost, $additionalJobCost, $progress, $contractor_id, $work_center_id, $backjob, $completionDate, $additional_job_order_planned_start_date, $additional_job_order_planned_finish_date, $additional_ob_order_date_started, $additional_job_order_remarks, $company_id, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function saveJobOrderProgress() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_job_order_id'], ENT_QUOTES, 'UTF-8');
        $progress = htmlspecialchars($_POST['job_order_progress'], ENT_QUOTES, 'UTF-8');
        $company_id = htmlspecialchars($_POST['job_order_company_id'], ENT_QUOTES, 'UTF-8');
        $cost = htmlspecialchars($_POST['job_order_cost'], ENT_QUOTES, 'UTF-8');
        $jobCost = htmlspecialchars($_POST['job_cost'], ENT_QUOTES, 'UTF-8');
        $contractor_id = htmlspecialchars($_POST['job_order_contractor_id'], ENT_QUOTES, 'UTF-8');
        $work_center_id = htmlspecialchars($_POST['job_order_work_center_id'], ENT_QUOTES, 'UTF-8');
        $backjob = htmlspecialchars($_POST['job_order_backjob'], ENT_QUOTES, 'UTF-8');
        $completionDate = $this->systemModel->checkDate('empty', $_POST['job_order_completion_date'], '', 'Y-m-d', '');
        $job_order_planned_start_date = $this->systemModel->checkDate('empty', $_POST['job_order_planned_start_date'], '', 'Y-m-d', '');
        $job_order_planned_finish_date = $this->systemModel->checkDate('empty', $_POST['job_order_planned_finish_date'], '', 'Y-m-d', '');
        $job_order_date_started = $this->systemModel->checkDate('empty', $_POST['job_order_date_started'], '', 'Y-m-d', '');
        $job_order_remarks = htmlspecialchars($_POST['job_order_remarks'], ENT_QUOTES, 'UTF-8');

        if($progress < 100){
            $completionDate = null;
        }
    
        $this->salesProposalModel->updateSalesProposalJobOrderProgress($salesProposalJobOrderID, $cost, $jobCost, $progress, $contractor_id, $work_center_id, $backjob, $completionDate, $job_order_planned_start_date, $job_order_planned_finish_date, $job_order_date_started, $job_order_remarks, $company_id, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function paidJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['job_order_id'], ENT_QUOTES, 'UTF-8');
        $reference_number = htmlspecialchars($_POST['reference_number'], ENT_QUOTES, 'UTF-8');
        $payment_date = $this->systemModel->checkDate('empty', $_POST['payment_date'], '', 'Y-m-d', '');

        $salesProposalJobOrderDetails = $this->salesProposalModel->getSalesProposalJobOrder($salesProposalJobOrderID);
        $sales_proposal_id = $salesProposalJobOrderDetails['sales_proposal_id'];
        $cost_markup = $salesProposalJobOrderDetails['cost_markup'];
        $job_cost = $salesProposalJobOrderDetails['job_cost'];
        $job_order = $salesProposalJobOrderDetails['job_order'];
        $work_center_id = $salesProposalJobOrderDetails['work_center_id'];
        $debit_company_id = $salesProposalJobOrderDetails['debit_company_id'] ?? 1;

        $workCenterDetails = $this->workCenterModel->getWorkCenter($work_center_id);
        $work_center_name = $workCenterDetails['work_center_name'] ?? null;
        $entry_type = 'Job Order';

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($sales_proposal_id);
        $sales_proposal_number = $salesProposalDetails['sales_proposal_number'] ?? null;
        $company_id = $salesProposalDetails['company_id'] ?? null;
        $product_id = $salesProposalDetails['product_id'] ?? null;

        $productDetails = $this->productModel->getProduct($product_id);
        $product_status = $productDetails['product_status'] ?? 'Draft';

        $this->salesProposalModel->createJobOrderEntry($sales_proposal_number, $salesProposalJobOrderID, $entry_type, $debit_company_id, $company_id, $job_cost, $cost_markup, $product_status, $userID);

        $this->salesProposalModel->updateSalesProposalJobOrderPaid($salesProposalJobOrderID, $reference_number, $payment_date, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function cancelPaidJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_job_order_id'], ENT_QUOTES, 'UTF-8');
    
        $this->salesProposalModel->updateSalesProposalJobOrderPaidCancel($salesProposalJobOrderID, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function paidAdditionalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesAdditionalProposalJobOrderID = htmlspecialchars($_POST['job_order_id'], ENT_QUOTES, 'UTF-8');
        $reference_number = htmlspecialchars($_POST['reference_number'], ENT_QUOTES, 'UTF-8');
        $payment_date = $this->systemModel->checkDate('empty', $_POST['payment_date'], '', 'Y-m-d', '');

        $salesProposalJobOrderDetails = $this->salesProposalModel->getSalesProposalAdditionalJobOrder($salesAdditionalProposalJobOrderID);
        $sales_proposal_id = $salesProposalJobOrderDetails['sales_proposal_id'];
        $cost_markup = $salesProposalJobOrderDetails['cost_markup'];
        $job_cost = $salesProposalJobOrderDetails['job_cost'];
        $particulars = $salesProposalJobOrderDetails['particulars'];
        $work_center_id = $salesProposalJobOrderDetails['work_center_id'];
        $debit_company_id = $salesProposalJobOrderDetails['debit_company_id'] ?? 1;

        $workCenterDetails = $this->workCenterModel->getWorkCenter($work_center_id);
        $work_center_name = $workCenterDetails['work_center_name'] ?? null;
        $entry_type = 'Additional Job Order';

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($sales_proposal_id);
        $sales_proposal_number = $salesProposalDetails['sales_proposal_number'] ?? null;
        $company_id = $salesProposalDetails['company_id'] ?? null;
        $product_id = $salesProposalDetails['product_id'] ?? null;

        $productDetails = $this->productModel->getProduct($product_id);
        $product_status = $productDetails['product_status'] ?? 'Draft';

        $this->salesProposalModel->createJobOrderEntry($sales_proposal_number, $salesAdditionalProposalJobOrderID, $entry_type, $debit_company_id, $company_id, $job_cost, $cost_markup, $product_status, $userID);
    
        $this->salesProposalModel->updateSalesProposalAdditionalJobOrderPaid($salesAdditionalProposalJobOrderID, $reference_number, $payment_date, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function cancelPaidAdditionalJobOrder() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesAdditionalProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_additional_job_order_id'], ENT_QUOTES, 'UTF-8');
    
        $this->salesProposalModel->updateSalesProposalAdditionalJobOrderPaidCancel($salesAdditionalProposalJobOrderID, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function cancelJobOrderProgress() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalJobOrderID = htmlspecialchars($_POST['sales_proposal_job_order_id'], ENT_QUOTES, 'UTF-8');
        $job_order_cancellation_reason = htmlspecialchars($_POST['job_order_cancellation_reason'], ENT_QUOTES, 'UTF-8');

        $jobOrderCancellationConfimationImageFileName = $_FILES['job_order_cancellation_confirmation_image']['name'];
        $jobOrderCancellationConfimationImageFileSize = $_FILES['job_order_cancellation_confirmation_image']['size'];
        $jobOrderCancellationConfimationImageFileError = $_FILES['job_order_cancellation_confirmation_image']['error'];
        $jobOrderCancellationConfimationImageTempName = $_FILES['job_order_cancellation_confirmation_image']['tmp_name'];
        $jobOrderCancellationConfimationImageFileExtension = explode('.', $jobOrderCancellationConfimationImageFileName);
        $jobOrderCancellationConfimationImageActualFileExtension = strtolower(end($jobOrderCancellationConfimationImageFileExtension));

        $uploadSetting = $this->uploadSettingModel->getUploadSetting(11);
        $maxFileSize = $uploadSetting['max_file_size'];

        $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(11);
        $allowedFileExtensions = [];

        foreach ($uploadSettingFileExtension as $row) {
            $fileExtensionID = $row['file_extension_id'];
            $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
            $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
        }

        if (!in_array($jobOrderCancellationConfimationImageActualFileExtension, $allowedFileExtensions)) {
            $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
            echo json_encode($response);
            exit;
        }
            
        if(empty($jobOrderCancellationConfimationImageTempName)){
            echo json_encode(['success' => false, 'message' => 'Please choose the cancellation confirmation image.']);
            exit;
        }
            
        if($jobOrderCancellationConfimationImageFileError){
            echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
            exit;
        }
            
        if($jobOrderCancellationConfimationImageFileSize > ($maxFileSize * 1048576)){
            echo json_encode(['success' => false, 'message' => 'The cancellation confirmation image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
            exit;
        }

        $fileName = $this->securityModel->generateFileName();
        $fileNew = $fileName . '.' . $jobOrderCancellationConfimationImageActualFileExtension;

        $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/client_confirmation/';
        $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/client_confirmation/' . $fileNew;
        $filePath = $directory . $fileNew;

        $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

        if(!$directoryChecker){
            echo json_encode(['success' => false, 'message' => $directoryChecker]);
             exit;
        }

        if(!move_uploaded_file($jobOrderCancellationConfimationImageTempName, $fileDestination)){
            echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
            exit;
        }
    
        $this->salesProposalModel->cancelSalesProposalJobOrderProgress($salesProposalJobOrderID, $job_order_cancellation_reason, $filePath, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    
    public function cancelAdditionalJobOrderProgress() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalAdditionalJobOrderID = htmlspecialchars($_POST['sales_proposal_additional_job_order_id'], ENT_QUOTES, 'UTF-8');    
        $additional_job_order_cancellation_reason = htmlspecialchars($_POST['additional_job_order_cancellation_reason'], ENT_QUOTES, 'UTF-8');
    
        $additionalJobOrderCancellationConfimationImageFileName = $_FILES['additional_job_order_cancellation_confirmation_image']['name'];
        $additionalJobOrderCancellationConfimationImageFileSize = $_FILES['additional_job_order_cancellation_confirmation_image']['size'];
        $additionalJobOrderCancellationConfimationImageFileError = $_FILES['additional_job_order_cancellation_confirmation_image']['error'];
        $additionalJobOrderCancellationConfimationImageTempName = $_FILES['additional_job_order_cancellation_confirmation_image']['tmp_name'];
        $additionalJobOrderCancellationConfimationImageFileExtension = explode('.', $additionalJobOrderCancellationConfimationImageFileName);
        $additionalJobOrderCancellationConfimationImageActualFileExtension = strtolower(end($additionalJobOrderCancellationConfimationImageFileExtension));

        $uploadSetting = $this->uploadSettingModel->getUploadSetting(11);
        $maxFileSize = $uploadSetting['max_file_size'];

        $uploadSettingFileExtension = $this->uploadSettingModel->getUploadSettingFileExtension(11);
        $allowedFileExtensions = [];

        foreach ($uploadSettingFileExtension as $row) {
            $fileExtensionID = $row['file_extension_id'];
            $fileExtensionDetails = $this->fileExtensionModel->getFileExtension($fileExtensionID);
            $allowedFileExtensions[] = $fileExtensionDetails['file_extension_name'];
        }

        if (!in_array($additionalJobOrderCancellationConfimationImageActualFileExtension, $allowedFileExtensions)) {
            $response = ['success' => false, 'message' => 'The file uploaded is not supported.'];
            echo json_encode($response);
            exit;
        }
            
        if(empty($additionalJobOrderCancellationConfimationImageTempName)){
            echo json_encode(['success' => false, 'message' => 'Please choose the cancellation confirmation image.']);
            exit;
        }
            
        if($additionalJobOrderCancellationConfimationImageFileError){
            echo json_encode(['success' => false, 'message' => 'An error occurred while uploading the file.']);
            exit;
        }
            
        if($additionalJobOrderCancellationConfimationImageFileSize > ($maxFileSize * 1048576)){
            echo json_encode(['success' => false, 'message' => 'The cancellation confirmation image exceeds the maximum allowed size of ' . $maxFileSize . ' Mb.']);
            exit;
        }

        $fileName = $this->securityModel->generateFileName();
        $fileNew = $fileName . '.' . $additionalJobOrderCancellationConfimationImageActualFileExtension;

        $directory = DEFAULT_SALES_PROPOSAL_RELATIVE_PATH_FILE.'/client_confirmation/';
        $fileDestination = $_SERVER['DOCUMENT_ROOT'] . DEFAULT_SALES_PROPOSAL_FULL_PATH_FILE . '/client_confirmation/' . $fileNew;
        $filePath = $directory . $fileNew;

        $directoryChecker = $this->securityModel->directoryChecker('.' . $directory);

        if(!$directoryChecker){
            echo json_encode(['success' => false, 'message' => $directoryChecker]);
             exit;
        }

        if(!move_uploaded_file($additionalJobOrderCancellationConfimationImageTempName, $fileDestination)){
            echo json_encode(['success' => false, 'message' => 'There was an error uploading your file.']);
            exit;
        }

        $this->salesProposalModel->cancelSalesProposalAdditionalJobOrderProgress($salesProposalAdditionalJobOrderID, $additional_job_order_cancellation_reason, $filePath, $userID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteSalesProposalDepositAmount
    # Description: 
    # Delete the sales proposal deposit amount if it exists; otherwise, return an error message.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function deleteSalesProposalDepositAmount() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalDepositAmountID = htmlspecialchars($_POST['sales_proposal_deposit_amount_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalDepositAmountExist = $this->salesProposalModel->checkSalesProposalDepositAmountExist($salesProposalDepositAmountID);
        $total = $checkSalesProposalDepositAmountExist['total'] ?? 0;

        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalDepositAmount($salesProposalDepositAmountID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: deleteSalesProposalPDCManualInput
    # Description: 
    # Delete the sales proposal deposit amount if it exists; otherwise, return an error message.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function deleteSalesProposalPDCManualInput() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $salesProposalManualPDCInputID = htmlspecialchars($_POST['sales_proposal_manual_pdc_input_id'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalManualPDCInputExist = $this->salesProposalModel->checkSalesProposalManualPDCInputExist($salesProposalManualPDCInputID);
        $total = $checkSalesProposalManualPDCInputExist['total'] ?? 0;

        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }
    
        $this->salesProposalModel->deleteSalesProposalManualPDCInput($salesProposalManualPDCInputID);
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: generatePDC
    # Description: 
    # Updates the existing sales proposal accessories if it exists; otherwise, inserts a new sales proposal accessories.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function generatePDC() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        $userID = $_SESSION['user_id'];
        $contactID = $_SESSION['contact_id'];
        $salesProposalID = htmlspecialchars($_POST['sales_proposal_id'], ENT_QUOTES, 'UTF-8');
        $noOfPDC = htmlspecialchars($_POST['no_of_pdc'], ENT_QUOTES, 'UTF-8');
        $firstCheckNumber = htmlspecialchars($_POST['pdc_first_check_number'], ENT_QUOTES, 'UTF-8');
        $bankBranch = htmlspecialchars($_POST['pdc_bank_branch'], ENT_QUOTES, 'UTF-8');
        $accountNumber = htmlspecialchars($_POST['pdc_account_number'], ENT_QUOTES, 'UTF-8');
    
        $user = $this->userModel->getUserByID($userID);
    
        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }
    
        $checkSalesProposalExist = $this->salesProposalModel->checkSalesProposalExist($salesProposalID);
        $total = $checkSalesProposalExist['total'] ?? 0;
    
        if($total === 0){
            echo json_encode(['success' => false, 'notExist' =>  true]);
            exit;
        }

        $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);

        $loanNumber = $salesProposalDetails['loan_number'];
        $customerID = $salesProposalDetails['customer_id'];
        $startDate = $this->systemModel->checkDate('empty', $salesProposalDetails['actual_start_date'], '', 'Y-m-d', '');
        $termLength = $salesProposalDetails['term_length'] ?? 0;
        $termType = $salesProposalDetails['term_type'] ?? 0;
        $paymentFrequency = $salesProposalDetails['payment_frequency'] ?? null;
        $numberOfPayments = $salesProposalDetails['number_of_payments'] ?? null;
        $companyID = $salesProposalDetails['company_id'] ?? null;

        if($noOfPDC <= $numberOfPayments){
            $salesProposalPricingComputationDetails = $this->salesProposalModel->getSalesProposalPricingComputation($salesProposalID);
            $repaymentAmount = $salesProposalPricingComputationDetails['repayment_amount'] ?? 0;
    
            for ($i = 0; $i < $numberOfPayments; $i++) {
                $dueDate = $this->calculateDueDate2($startDate, $paymentFrequency, ($i + 1), $termType, $termLength);
    
                if(($i + 1) >= 1 && ($i + 1) <= 9){
                    $extension = '0' . ($i + 1);
                }
                else{
                    $extension = ($i + 1);
                }

                if($i < $noOfPDC){
                    if($i == 0){
                        $checkNumber = $firstCheckNumber;
                    }
                    else{
                        $checkNumber = $checkNumber + 1;
                    }
                }
                else{
                    $checkNumber = 'LACKING-' . $loanNumber . ' - ' . ($extension);
                }

                $this->salesProposalModel->insertPDCCollection($salesProposalID, $loanNumber, $customerID, $repaymentAmount, $checkNumber, $dueDate, $bankBranch, $accountNumber, $companyID, $userID);
                
                $this->salesProposalModel->insertSalesProposalRepayment($salesProposalID, $loanNumber, $loanNumber . ' - ' . ($extension), $dueDate, $repaymentAmount, $userID);
            }

            $this->salesProposalModel->insertPDCManualInputCollection($salesProposalID, $loanNumber, $customerID, $companyID, $userID);
        }
        else{
            echo json_encode(['success' => false, 'exceedPDC' =>  true]);
            exit;
        }
            
        echo json_encode(['success' => true]);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Get details methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalBasicDetails
    # Description: 
    # Handles the retrieval of product subcategory details such as product subcategory name, etc.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalBasicDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $productID = $salesProposalDetails['product_id'];
            $initialApprovingOfficer = $salesProposalDetails['initial_approving_officer'];
            $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
            $initialApprovalBy = $salesProposalDetails['initial_approval_by'];
            $approvalBy = $salesProposalDetails['approval_by'];

            $createdByDetails = $this->userModel->getUserByID($salesProposalDetails['created_by']);
            $createdByName = strtoupper($createdByDetails['file_as'] ?? null);

            $productDetails = $this->productModel->getProduct($productID);
            $stockNumber = $productDetails['stock_number'] ?? null;
            $productDescription = $productDetails['description'] ?? null;

            $approvalByDetails = $this->customerModel->getPersonalInformation($approvalBy);
            $approvalByName = $approvalByDetails['file_as'] ?? null;

            $initialApprovalByDetails = $this->customerModel->getPersonalInformation($initialApprovalBy);
            $initialApprovalByName = $initialApprovalByDetails['file_as'] ?? null;

            $initialApprovingOfficerDetails = $this->customerModel->getPersonalInformation($initialApprovingOfficer);
            $initialApprovingOfficerName = strtoupper($initialApprovingOfficerDetails['file_as'] ?? null);

            $finalApprovingOfficerDetails = $this->customerModel->getPersonalInformation($finalApprovingOfficer);
            $finalApprovingOfficerName = strtoupper($finalApprovingOfficerDetails['file_as'] ?? null);

            $salesProposalAdditionalJobOrderTotalDetails = $this->salesProposalModel->getSalesProposalAdditionalJobOrderTotal($salesProposalID);
            $progress = $this->salesProposalModel->getJobOrderMonitoringTotalProgress($salesProposalID)['total_progress_percentage'] ?? 0;

            $salesProposalPricingComputationDetails = $this->salesProposalModel->getSalesProposalPricingComputation($salesProposalID);
            $outstanding_balance = $salesProposalPricingComputationDetails['outstanding_balance'] ?? 0;

            $pmsMatrixIds = $this->salesProposalModel->getPMSMatrixIds($salesProposalID);

            $response = [
                'success' => true,
                'salesProposalNumber' => $salesProposalDetails['sales_proposal_number'],
                'productID' => $productID,
                'productType' => $salesProposalDetails['product_type'] ?? null,
                'transactionType' => $salesProposalDetails['transaction_type'] ?? null,
                'financingInstitution' => $salesProposalDetails['financing_institution'] ?? null,
                'renewalTag' => $salesProposalDetails['renewal_tag'] ?? null,
                'pmsCatalogId' => $salesProposalDetails['pms_catalog_id'] ?? null,
                'pmsProductId' => $salesProposalDetails['pms_product_id'] ?? null,
                'pmsMatrixIds' => $pmsMatrixIds,
                'applicationSourceID' => $salesProposalDetails['application_source_id'] ?? null,
                'commissionAmount' => $salesProposalDetails['commission_amount'] ?? null,
                'initialApprovalRemarks' => $salesProposalDetails['initial_approval_remarks'] ?? null,
                'finalApprovalRemarks' => $salesProposalDetails['final_approval_remarks'] ?? null,
                'installmentSalesApprovalRemarks' => $salesProposalDetails['installment_sales_approval_remarks'] ?? null,
                'ci_recommendation' => $salesProposalDetails['ci_recommendation'] ?? '',
                'rejectionReason' => $salesProposalDetails['rejection_reason'] ?? null,
                'cancellationReason' => $salesProposalDetails['cancellation_reason'] ?? null,
                'setToDraftReason' => $salesProposalDetails['set_to_draft_reason'] ?? null,
                'releaseRemarks' => $salesProposalDetails['release_remarks'] ?? null,
                'comakerID' => $salesProposalDetails['comaker_id'] ?? null,
                'additionalMakerID' => $salesProposalDetails['additional_maker_id'] ?? null,
                'comakerID2' => $salesProposalDetails['comaker_id2'] ?? null,
                'initialApprovalByName' => $initialApprovalByName,
                'initialApprovingOfficerName' => $initialApprovingOfficerName,
                'finalApprovingOfficerName' => $finalApprovingOfficerName,
                'approvalByName' => $approvalByName,
                'jobOrderProgress' => number_format($progress,2) . '%',
                'productName' => $stockNumber . ' - ' . $productDescription,
                'drNumber' => $salesProposalDetails['dr_number'],
                'releaseTo' => $salesProposalDetails['release_to'],
                'totalAdditionalJobOrder' => number_format($salesProposalAdditionalJobOrderTotalDetails['total'] ?? 0, 2),
                'actualStartDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['actual_start_date'], '', 'm/d/Y', ''),
                'referredBy' => $salesProposalDetails['referred_by'],
                'releaseDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['release_date'], '', 'm/d/Y', ''),
                'startDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['start_date'], '', 'm/d/Y', ''),
                'createdDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['created_date'], '', 'm/d/Y', ''),
                'firstDueDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['first_due_date'], '', 'm/d/Y', ''),
                'maturityDate' =>  date('F d, Y', strtotime("+". $salesProposalDetails['term_length'] ." " . $salesProposalDetails['term_type'] , strtotime($salesProposalDetails['actual_start_date']))),
                'termLength' => $salesProposalDetails['term_length'],
                'termType' => $salesProposalDetails['term_type'],
                'numberOfPayments' => $salesProposalDetails['number_of_payments'],
                'paymentFrequency' => $salesProposalDetails['payment_frequency'],
                'remarks' => $salesProposalDetails['remarks'],
                'companyID' => $salesProposalDetails['company_id'],
                'setToDraftFile' => $salesProposalDetails['set_to_draft_file'] ?? null,
                'otherDocumentFile' => $salesProposalDetails['other_document_file'] ?? null,
                'addOnLaborRate' => $salesProposalDetails['add_on_labor_rate'] ?? 0,
                'pmsLaborTotal' => $salesProposalDetails['pms_labor_total'] ?? 0,
                'addOnConsumablesRate' => $salesProposalDetails['add_on_consumables_rate'] ?? 0,
                'pmsConsumableTotal' => $salesProposalDetails['pms_consumable_total'] ?? 0,
                'initialApprovingOfficer' => $initialApprovingOfficer,
                'finalApprovingOfficer' => $finalApprovingOfficer,
                'summaryTotal' => number_format((($salesProposalAdditionalJobOrderTotalDetails['total'] ?? 0) + $outstanding_balance), 2),
                'createdByName' => $createdByName,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalUnitDetails
    # Description: 
    # Handles the retrieval of product subcategory details such as product subcategory name, etc.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalUnitDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $comakerID = $salesProposalDetails['comaker_id'];
            $productID = $salesProposalDetails['product_id'];
            $initialApprovingOfficer = $salesProposalDetails['initial_approving_officer'];
            $finalApprovingOfficer = $salesProposalDetails['final_approving_officer'];
            $initialApprovalBy = $salesProposalDetails['initial_approval_by'];
            $approvalBy = $salesProposalDetails['approval_by'];
            $finalOrcrName = $salesProposalDetails['final_orcr_name'];

            $createdByDetails = $this->customerModel->getPersonalInformation($salesProposalDetails['created_by']);
            $createdByName = strtoupper($createdByDetails['file_as'] ?? null);

            $productDetails = $this->productModel->getProduct($productID);
            $stockNumber = $productDetails['stock_number'] ?? null;
            $productDescription = $productDetails['description'] ?? null;
            $bodyTypeID = $productDetails['body_type_id'] ?? null;
            $colorID = $productDetails['color_id'] ?? null;
            $engineNumber = $productDetails['engine_number'] ?? null;

            $getBodyType = $this->bodyTypeModel->getBodyType($bodyTypeID);
            $bodyTypeName = $getBodyType['body_type_name'] ?? null;

            $getColor = $this->colorModel->getColor($colorID);
            $colorName = $getColor['color_name'] ?? null;

            $response = [
                'success' => true,
                'productID' => $productID,
                'forRegistration' => $salesProposalDetails['for_registration'],
                'withCR' => $salesProposalDetails['with_cr'],
                'forTransfer' => $salesProposalDetails['for_transfer'],
                'forChangeColor' => $salesProposalDetails['for_change_color'] ?? null,
                'forChangeBody' => $salesProposalDetails['for_change_body'] ?? null,
                'forChangeEngine' => $salesProposalDetails['for_change_engine'] ?? null,
                'oldColor' => $colorName,
                'newColor' => $salesProposalDetails['new_color'] ?? null,
                'oldBody' => $bodyTypeName,
                'newBody' => $salesProposalDetails['new_body'] ?? null,
                'oldEngine' => $engineNumber,
                'finalOrcrName' => $finalOrcrName,
                'newEngine' => $salesProposalDetails['new_engine'] ?? null,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalFuelDetails
    # Description: 
    # Handles the retrieval of product subcategory details such as product subcategory name, etc.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalFuelDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);

            $response = [
                'success' => true,
                'dieselFuelQuantity' => $salesProposalDetails['diesel_fuel_quantity'] ?? 0,
                'dieselPricePerLiter' => $salesProposalDetails['diesel_price_per_liter'] ?? 0,
                'regularFuelQuantity' => $salesProposalDetails['regular_fuel_quantity'] ?? 0,
                'regularPricePerLiter' => $salesProposalDetails['regular_price_per_liter'] ?? 0,
                'premiumFuelQuantity' => $salesProposalDetails['premium_fuel_quantity'] ?? 0,
                'premiumPricePerLiter' => $salesProposalDetails['premium_price_per_liter'] ?? 0,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalConfirmationDetails
    # Description: 
    # Handles the retrieval of product subcategory details such as product subcategory name, etc.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalConfirmationDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);

            $response = [
                'success' => true,
                'creditAdvice' => $this->systemModel->checkImage($salesProposalDetails['credit_advice'], 'default'),
                'clientConfirmation' => $this->systemModel->checkImage($salesProposalDetails['client_confirmation'], 'default'),
                'comakerConfirmation' => $this->systemModel->checkImage($salesProposalDetails['comaker_confirmation'], 'default'),
                'noDepositApproval' => $this->systemModel->checkImage($salesProposalDetails['no_deposit_approval'], 'default'),
                'newEngineStencil' => $this->systemModel->checkImage($salesProposalDetails['new_engine_stencil'], 'default'),
                'qualityControlForm' => $this->systemModel->checkImage($salesProposalDetails['quality_control_form'], 'default'),
                'outgoingChecklist' => $this->systemModel->checkImage($salesProposalDetails['outgoing_checklist'], 'default'),
                'unitImage' => $this->systemModel->checkImage($salesProposalDetails['unit_image'], 'default'),
                'unitBack' => $this->systemModel->checkImage($salesProposalDetails['unit_back'], 'default'),
                'unitLeft' => $this->systemModel->checkImage($salesProposalDetails['unit_left'], 'default'),
                'unitRight' => $this->systemModel->checkImage($salesProposalDetails['unit_right'], 'default'),
                'unitInterior' => $this->systemModel->checkImage($salesProposalDetails['unit_interior'], 'default'),
                'additionalJobOrderConfirmationImage' => $this->systemModel->checkImage($salesProposalDetails['additional_job_order_confirmation'], 'default'),
            ];

            echo json_encode($response);
            exit;
        }
    }

    public function getSalesProposalPMSTotal() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
            exit;
        }

        $salesProposalID = $_POST['sales_proposal_id'] ?? null;
        $userID = $_SESSION['user_id'] ?? null;

        if (empty($salesProposalID)) {
            echo json_encode(['success' => false, 'message' => 'Sales Proposal ID is required.']);
            exit;
        }

        $user = $this->userModel->getUserByID($userID);

        if (!$user || !$user['is_active']) {
            echo json_encode(['success' => false, 'isInactive' => true]);
            exit;
        }

        $totals = $this->salesProposalModel->getSalesProposalPMSTotal($salesProposalID);

        $response = [
            'success' => true,
            'max_consumables_total' => (float)($totals['max_consumables_total'] ?? 0),
            'max_labor_total'       => (float)($totals['max_labor_total'] ?? 0),
            'total_parts_cost'      => (float)($totals['total_parts_cost'] ?? 0),
            'grand_total'           => (float)($totals['grand_total'] ?? 0)
        ];

        echo json_encode($response);
        exit;
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalRefinancingDetails
    # Description: 
    # Handles the retrieval of product subcategory details such as product subcategory name, etc.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalRefinancingDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);

            $response = [
                'success' => true,
                'refStockNo' => $salesProposalDetails['ref_stock_no'] ?? '--',
                'refEngineNo' => $salesProposalDetails['ref_engine_no'] ?? 0,
                'refChassisNo' => $salesProposalDetails['ref_chassis_no'] ?? 0,
                'refPlateNo' => $salesProposalDetails['ref_plate_no'] ?? 0,
                'orcrNo' => $salesProposalDetails['orcr_no'],
                'receivedFrom' => $salesProposalDetails['received_from'],
                'receivedFromAddress' => $salesProposalDetails['received_from_address'],
                'receivedFromIDType' => $salesProposalDetails['received_from_id_type'],
                'receivedFromIDNumber' => $salesProposalDetails['received_from_id_number'],
                'unitDescription' => $salesProposalDetails['unit_description'] ?? '',
                'orcrDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['orcr_date'], '', 'm/d/Y', ''),
                'orcrExpiryDate' =>  $this->systemModel->checkDate('empty', $salesProposalDetails['orcr_expiry_date'], '', 'm/d/Y', '')
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalAccessoriesDetails
    # Description: 
    # Handles the retrieval of sales proposal accessories details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalAccessoriesDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_accessories_id']) && !empty($_POST['sales_proposal_accessories_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalAccessoriesID = $_POST['sales_proposal_accessories_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalAccessoriesDetails = $this->salesProposalModel->getSalesProposalAccessories($salesProposalAccessoriesID);

            $response = [
                'success' => true,
                'accessories' => $salesProposalAccessoriesDetails['accessories'],
                'cost' => $salesProposalAccessoriesDetails['cost']
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalAccessoriesTotalDetails
    # Description: 
    # Handles the retrieval of sales proposal accessories total details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalAccessoriesTotalDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalAccessoriesTotalDetails = $this->salesProposalModel->getSalesProposalAccessoriesTotal($salesProposalID);

            $response = [
                'success' => true,
                'total' => number_format($salesProposalAccessoriesTotalDetails['total'] ?? 0, 2)
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalJobOrderDetails
    # Description: 
    # Handles the retrieval of sales proposal job order details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalJobOrderDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_job_order_id']) && !empty($_POST['sales_proposal_job_order_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalJobOrderID = $_POST['sales_proposal_job_order_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalJobOrderDetails = $this->salesProposalModel->getSalesProposalJobOrder($salesProposalJobOrderID);

            $response = [
                'success' => true,
                'jobOrder' => $salesProposalJobOrderDetails['job_order'],
                'cost' => $salesProposalJobOrderDetails['cost'],
                'jobCost' => $salesProposalJobOrderDetails['job_cost'],
                'progress' => $salesProposalJobOrderDetails['progress'],
                'companyID' => $salesProposalJobOrderDetails['company_id'],
                'remarks' => $salesProposalJobOrderDetails['remarks'],
                'contractorID' => $salesProposalJobOrderDetails['contractor_id'],
                'workCenterID' => $salesProposalJobOrderDetails['work_center_id'],
                'backjob' => $salesProposalJobOrderDetails['backjob'],
                'paymentDate' =>  $this->systemModel->checkDate('empty', $salesProposalJobOrderDetails['payment_date'], '', 'm/d/Y', ''),
                'completionDate' =>  $this->systemModel->checkDate('empty', $salesProposalJobOrderDetails['completion_date'], '', 'm/d/Y', ''),
                'plannedStartDate' =>  $this->systemModel->checkDate('empty', $salesProposalJobOrderDetails['planned_start_date'], '', 'm/d/Y', ''),
                'plannedFinishDate' =>  $this->systemModel->checkDate('empty', $salesProposalJobOrderDetails['planned_finish_date'], '', 'm/d/Y', ''),
                'dateStarted' =>  $this->systemModel->checkDate('empty', $salesProposalJobOrderDetails['date_started'], '', 'm/d/Y', ''),
            ];

            echo json_encode($response);
            exit;
        }
    }

    public function getSalesProposalConditionDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        if (isset($_POST['sales_proposal_condition_id']) && !empty($_POST['sales_proposal_condition_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalConditionID = $_POST['sales_proposal_condition_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }

            $salesProposalConditionDetails = $this->salesProposalModel->getSalesProposalCondition($salesProposalConditionID);

            $response = [
                'success' => true,
                'approvalCondition' => $salesProposalConditionDetails['approval_condition'],
                'conditionType' => $salesProposalConditionDetails['condition_type'],
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalJobOrderTotalDetails
    # Description: 
    # Handles the retrieval of sales proposal job order total details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalJobOrderTotalDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalJobOrderTotalDetails = $this->salesProposalModel->getSalesProposalJobOrderTotal($salesProposalID);

            $response = [
                'success' => true,
                'total' => number_format($salesProposalJobOrderTotalDetails['total'] ?? 0, 2)
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalAdditionalJobOrderDetails
    # Description: 
    # Handles the retrieval of sales proposal job order details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalAdditionalJobOrderDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_additional_job_order_id']) && !empty($_POST['sales_proposal_additional_job_order_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalAdditionalJobOrderID = $_POST['sales_proposal_additional_job_order_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalAdditionalJobOrderDetails = $this->salesProposalModel->getSalesProposalAdditionalJobOrder($salesProposalAdditionalJobOrderID);

            $response = [
                'success' => true,
                'jobOrderNumber' => $salesProposalAdditionalJobOrderDetails['job_order_number'],
                'jobOrderDate' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['job_order_date'], '', 'm/d/Y', ''),
                'particulars' =>  $salesProposalAdditionalJobOrderDetails['particulars'],
                'cost' => $salesProposalAdditionalJobOrderDetails['cost'],
                'jobCost' => $salesProposalAdditionalJobOrderDetails['job_cost'],
                'progress' => $salesProposalAdditionalJobOrderDetails['progress'],
                'companyID' => $salesProposalAdditionalJobOrderDetails['company_id'],
                'remarks' => $salesProposalAdditionalJobOrderDetails['remarks'],
                'contractorID' => $salesProposalAdditionalJobOrderDetails['contractor_id'],
                'workCenterID' => $salesProposalAdditionalJobOrderDetails['work_center_id'],
                'backjob' => $salesProposalAdditionalJobOrderDetails['backjob'],
                'paymentDate' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['payment_date'], '', 'm/d/Y', ''),
                'completionDate' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['completion_date'], '', 'm/d/Y', ''),
                'plannedStartDate' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['planned_start_date'], '', 'm/d/Y', ''),
                'plannedFinishDate' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['planned_finish_date'], '', 'm/d/Y', ''),
                'dateStarted' =>  $this->systemModel->checkDate('empty', $salesProposalAdditionalJobOrderDetails['date_started'], '', 'm/d/Y', ''),
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalAdditionalJobOrderTotalDetails
    # Description: 
    # Handles the retrieval of sales proposal additional job order total details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalAdditionalJobOrderTotalDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalAdditionalJobOrderTotalDetails = $this->salesProposalModel->getSalesProposalAdditionalJobOrderTotal($salesProposalID);

            $response = [
                'success' => true,
                'total' => number_format($salesProposalAdditionalJobOrderTotalDetails['total'] ?? 0, 2)
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalPricingComputationDetails
    # Description: 
    # Handles the retrieval of sales proposal pricing computation details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalPricingComputationDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalPricingComputationDetails = $this->salesProposalModel->getSalesProposalPricingComputation($salesProposalID);
            $total_delivery_price = $salesProposalPricingComputationDetails['total_delivery_price'] ?? 0;

            $response = [
                'success' => true,
                'deliveryPrice' => $salesProposalPricingComputationDetails['delivery_price'] ?? '',
                'nominalDiscount' => $salesProposalPricingComputationDetails['nominal_discount'] ?? '',
                'totalDeliveryPrice' => $salesProposalPricingComputationDetails['total_delivery_price'] ?? 0,
                'addOnCharge' => $salesProposalPricingComputationDetails['add_on_charge'] ?? 0,
                'costOfAccessories' => $salesProposalPricingComputationDetails['cost_of_accessories'] ?? 0,
                'reconditioningCost' => $salesProposalPricingComputationDetails['reconditioning_cost'] ?? 0,
                'downpayment' => $salesProposalPricingComputationDetails['downpayment'] ?? 0,
                'interestRate' => $salesProposalPricingComputationDetails['interest_rate'] ?? 0,
                'repaymentAmount' => $salesProposalPricingComputationDetails['repayment_amount'] ?? 0,
                'pnAmount' => $salesProposalPricingComputationDetails['pn_amount'] ?? 0,
                'subtotal' => $salesProposalPricingComputationDetails['subtotal'] ?? 0,
                'outstandingBalance' => $salesProposalPricingComputationDetails['outstanding_balance'] ?? 0,
                'amountFinanced' => $salesProposalPricingComputationDetails['amount_financed'] ?? 0,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalInsuranceRequestDetails
    # Description: 
    # Handles the retrieval of sales proposal pricing computation details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalInsuranceRequestDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
            $productID = $salesProposalDetails['product_id'];

            $productDetails = $this->productModel->getProduct($productID);
            $productPrice = $productDetails['product_price'] ?? 0 * 1000;
            $productSubategoryID = $productDetails['product_subcategory_id'] ?? null;

            $productSubcategoryDetails = $this->productSubcategoryModel->getProductSubcategory($productSubategoryID);
            $productCategory = $productSubcategoryDetails['product_category_id'] ?? null;

            if($productCategory == '1' || $productCategory == '3'){
                $odRate = 2.4;
            }
            else{
                $odRate = 1.25;
            }

            $odTheftPremium = $productPrice * ($odRate/100);
            $vatPremium = $odTheftPremium * (12/100);
            $docStamps = $odTheftPremium * (12.5/100);
            $localGovtTax = $odTheftPremium * (0.5/100);
            $gross = $odTheftPremium + $vatPremium + $docStamps + $localGovtTax;

            $response = [
                'success' => true,
                'odTheft' => number_format($productPrice, 2),
                'odRate' => number_format($odRate, 2) . '%',
                'odTheftPremium' => number_format($odTheftPremium, 2),
                'vatPremium' => number_format($vatPremium, 2),
                'docStamps' => number_format($docStamps, 2),
                'localGovtTax' => number_format($localGovtTax, 2),
                'gross' => number_format($gross, 2),
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalOtherChargesDetails
    # Description: 
    # Handles the retrieval of sales proposal other charges details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalOtherChargesDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalOtherChargesDetails = $this->salesProposalModel->getSalesProposalOtherCharges($salesProposalID);

            $response = [
                'success' => true,
                'insuranceCoverage' => $salesProposalOtherChargesDetails['insurance_coverage'] ?? 0,
                'insurancePremium' => $salesProposalOtherChargesDetails['insurance_premium'] ?? 0,
                'handlingFee' => $salesProposalOtherChargesDetails['handling_fee'] ?? 0,
                'transferFee' => $salesProposalOtherChargesDetails['transfer_fee'] ?? 0,
                'registrationFee' => $salesProposalOtherChargesDetails['registration_fee'] ?? 0,
                'docStampTax' => $salesProposalOtherChargesDetails['doc_stamp_tax'] ?? 0,
                'totalOtherCharges' => $salesProposalOtherChargesDetails['total_other_charges'] ?? 0,
                'transactionFee' => $salesProposalOtherChargesDetails['transaction_fee'] ?? 0,
                'insurancePremiumDiscount' => $salesProposalOtherChargesDetails['insurance_premium_discount'] ?? 0,
                'handlingFeeDiscount' => $salesProposalOtherChargesDetails['handling_fee_discount'] ?? 0,
                'docStampTaxDiscount' => $salesProposalOtherChargesDetails['doc_stamp_tax_discount'] ?? 0,
                'transactionFeeDiscount' => $salesProposalOtherChargesDetails['transaction_fee_discount'] ?? 0,
                'transferFeeDiscount' => $salesProposalOtherChargesDetails['transfer_fee_discount'] ?? 0,
                'insurancePremiumSubtotal' => $salesProposalOtherChargesDetails['insurance_premium_subtotal'] ?? 0,
                'handlingFeeSubtotal' => $salesProposalOtherChargesDetails['handling_fee_subtotal'] ?? 0,
                'docStampTaxSubtotal' => $salesProposalOtherChargesDetails['doc_stamp_tax_subtotal'] ?? 0,
                'transactionFeeSubtotal' => $salesProposalOtherChargesDetails['transaction_fee_subtotal'] ?? 0,
                'transferFeeSubtotal' => $salesProposalOtherChargesDetails['transfer_fee_subtotal'] ?? 0,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalOtherProductDetails
    # Description: 
    # Handles the retrieval of sales proposal other charges details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalOtherProductDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalOtherChargesDetails = $this->salesProposalModel->getSalesProposalOtherProductDetails($salesProposalID);

            $response = [
                'success' => true,
                'yearModel' => $salesProposalOtherChargesDetails['year_model'] ?? null,
                'crNo' => $salesProposalOtherChargesDetails['cr_no'] ?? null,
                'mvFileNo' => $salesProposalOtherChargesDetails['mv_file_no'] ?? null,
                'make' => $salesProposalOtherChargesDetails['make'] ?? null,
                'productDescription' => $salesProposalOtherChargesDetails['product_description'] ?? null,
                'businessStyle' => $salesProposalOtherChargesDetails['business_style'] ?? null,
                'invoiceNumber' => $salesProposalOtherChargesDetails['invoice_number'] ?? null,
                'si' => $salesProposalOtherChargesDetails['si'] ?? null,
                'di' => $salesProposalOtherChargesDetails['di'] ?? null,
                'assured' => $salesProposalOtherChargesDetails['assured'] ?? null,
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalRenewalAmountDetails
    # Description: 
    # Handles the retrieval of sales proposal renewal amount details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalRenewalAmountDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_id']) && !empty($_POST['sales_proposal_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalID = $_POST['sales_proposal_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }

            $salesProposalDetails = $this->salesProposalModel->getSalesProposal($salesProposalID);
    
            $salesProposalRenewalAmountDetails = $this->salesProposalModel->getSalesProposalRenewalAmount($salesProposalID);

            if($salesProposalRenewalAmountDetails['insurance_coverage_second_year'] ?? 0 > 0){
                $secondYearInsuranceDate = date('F d, Y', strtotime("+1 year" , strtotime($salesProposalDetails['actual_start_date'])));
            }
            else{
                $secondYearInsuranceDate = '';
            }

            if($salesProposalRenewalAmountDetails['insurance_coverage_third_year'] ?? 0 > 0){
                $thirdYearInsuranceDate = date('F d, Y', strtotime("+2 year" , strtotime($salesProposalDetails['actual_start_date'])));
            }
            else{
                $thirdYearInsuranceDate = '';
            }

            if($salesProposalRenewalAmountDetails['insurance_coverage_fourth_year'] ?? 0 > 0){
                $fourthYearInsuranceDate = date('F d, Y', strtotime("+3 year" , strtotime($salesProposalDetails['actual_start_date'])));
            }
            else{
                $fourthYearInsuranceDate = '';
            }

            $response = [
                'success' => true,
                'registrationSecondYear' => $salesProposalRenewalAmountDetails['registration_second_year'] ?? 0,
                'registrationThirdYear' => $salesProposalRenewalAmountDetails['registration_third_year'] ?? 0,
                'registrationFourthYear' => $salesProposalRenewalAmountDetails['registration_fourth_year'] ?? 0,
                'insuranceCoverageSecondYear' => $salesProposalRenewalAmountDetails['insurance_coverage_second_year'] ?? 0,
                'insuranceCoverageThirdYear' => $salesProposalRenewalAmountDetails['insurance_coverage_third_year'] ?? 0,
                'insuranceCoverageFourthYear' => $salesProposalRenewalAmountDetails['insurance_coverage_fourth_year'] ?? 0,
                'insurancePremiumSecondYear' => $salesProposalRenewalAmountDetails['insurance_premium_second_year'] ?? 0,
                'insurancePremiumThirdYear' => $salesProposalRenewalAmountDetails['insurance_premium_third_year'] ?? 0,
                'insurancePremiumFourthYear' => $salesProposalRenewalAmountDetails['insurance_premium_fourth_year'] ?? 0,
                'secondYearInsuranceDate' => $secondYearInsuranceDate,
                'thirdYearInsuranceDate' => $thirdYearInsuranceDate,
                'fourthYearInsuranceDate' => $fourthYearInsuranceDate,

                'registrationSecondYearSummary' => number_format($salesProposalRenewalAmountDetails['registration_second_year'] ?? 0, 2),
                'registrationThirdYearSummary' => number_format($salesProposalRenewalAmountDetails['registration_third_year'] ?? 0, 2),
                'registrationFourthYearSummary' => number_format($salesProposalRenewalAmountDetails['registration_fourth_year'] ?? 0, 2),
                'insuranceCoverageSecondYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_coverage_second_year'] ?? 0, 2),
                'insuranceCoverageThirdYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_coverage_third_year'] ?? 0, 2),
                'insuranceCoverageFourthYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_coverage_fourth_year'] ?? 0, 2),
                'insurancePremiumSecondYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_premium_second_year'] ?? 0, 2),
                'insurancePremiumThirdYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_premium_third_year'] ?? 0, 2),
                'insurancePremiumFourthYearSummary' => number_format($salesProposalRenewalAmountDetails['insurance_premium_fourth_year'] ?? 0, 2)
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: getSalesProposalDepositAmountDetails
    # Description: 
    # Handles the retrieval of sales proposal job order details.
    #
    # Parameters: None
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function getSalesProposalDepositAmountDetails() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
    
        if (isset($_POST['sales_proposal_deposit_amount_id']) && !empty($_POST['sales_proposal_deposit_amount_id'])) {
            $userID = $_SESSION['user_id'];
            $salesProposalDepositAmountID = $_POST['sales_proposal_deposit_amount_id'];
    
            $user = $this->userModel->getUserByID($userID);
    
            if (!$user || !$user['is_active']) {
                echo json_encode(['success' => false, 'isInactive' => true]);
                exit;
            }
    
            $salesProposalDepositAmountDetails = $this->salesProposalModel->getSalesProposalDepositAmount($salesProposalDepositAmountID);

            $response = [
                'success' => true,
                'depositDate' =>  $this->systemModel->checkDate('empty', $salesProposalDepositAmountDetails['deposit_date'], '', 'm/d/Y', ''),
                'referenceNumber' =>  $salesProposalDepositAmountDetails['reference_number'],
                'depositAmount' =>  $salesProposalDepositAmountDetails['deposit_amount']
            ];

            echo json_encode($response);
            exit;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Send methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: sendOTP
    # Description: 
    # Sends an OTP (One-Time Password) to the user's email address.
    #
    # Parameters: 
    # - $email (string): The email address of the user.
    # - $otp (string): The OTP generated.
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function sendInitialApproval($email, $sales_proposal_number, $client_name, $productType, $stock_number, $company_id) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(3);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);
        $emailBody = str_replace('{PRODUCT_TYPE}', $productType, $emailBody);
        $emailBody = str_replace('{STOCK_NUMBER}', $stock_number, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress($email);
        
        if($company_id == 3){
            $mailer->addAddress('paolobaguisa@christianmotors.ph');
        }

        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }

    public function sendCIReportEvaluated($sales_proposal_number, $client_name) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(19);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress('christianbaguisa@christianmotors.ph');
        $mailer->addAddress('ma.garsula@christianmotors.ph');
        $mailer->addAddress('glenbonita@christianmotors.ph');
        $mailer->addAddress('j.pineda@christianmotors.ph');
        $mailer->addAddress('l.cabarles@christianmotors.ph');

        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }

    public function sendForDR($sales_proposal_number, $client_name, $product_type, $stock_number) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(23);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);
        $emailBody = str_replace('{PRODUCT_TYPE}', $product_type, $emailBody);
        $emailBody = str_replace('{STOCK_NUMBER}', $stock_number, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress('christianbaguisa@christianmotors.ph');
        $mailer->addAddress('glenbonita@christianmotors.ph');
        $mailer->addAddress('j.pineda@christianmotors.ph');
        $mailer->addAddress('l.cabarles@christianmotors.ph');

        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: sendOTP
    # Description: 
    # Sends an OTP (One-Time Password) to the user's email address.
    #
    # Parameters: 
    # - $email (string): The email address of the user.
    # - $otp (string): The OTP generated.
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function sendForReview($email, $sales_proposal_number, $client_name, $productType, $stock_number) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(6);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);
        $emailBody = str_replace('{PRODUCT_TYPE}', $productType, $emailBody);
        $emailBody = str_replace('{STOCK_NUMBER}', $stock_number, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress('l.cabarles@christianmotors.ph');
        $mailer->addAddress('j.pineda@christianmotors.ph');
        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: sendOTP
    # Description: 
    # Sends an OTP (One-Time Password) to the user's email address.
    #
    # Parameters: 
    # - $email (string): The email address of the user.
    # - $otp (string): The OTP generated.
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function sendFinalApproval($email, $sales_proposal_number, $client_name, $productType, $stock_number) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(4);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);
        $emailBody = str_replace('{PRODUCT_TYPE}', $productType, $emailBody);
        $emailBody = str_replace('{STOCK_NUMBER}', $stock_number, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress($email);
        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: sendOTP
    # Description: 
    # Sends an OTP (One-Time Password) to the user's email address.
    #
    # Parameters: 
    # - $email (string): The email address of the user.
    # - $otp (string): The OTP generated.
    #
    # Returns: Array
    #
    # -------------------------------------------------------------
    public function sendProceed($email, $sales_proposal_number, $client_name, $productType, $stock_number) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailFromName = $emailSetting['mail_from_name'] ?? null;
        $mailFromEmail = $emailSetting['mail_from_email'] ?? null;

        $notificationSettingDetails = $this->notificationSettingModel->getNotificationSetting(7);
        $emailSubject = $notificationSettingDetails['email_notification_subject'] ?? null;
        $emailBody = $notificationSettingDetails['email_notification_body'] ?? null;
        $emailBody = str_replace('{SALES_PROPOSAL_NUMBER}', $sales_proposal_number, $emailBody);
        $emailBody = str_replace('{CLIENT_NAME}', $client_name, $emailBody);
        $emailBody = str_replace('{PRODUCT_TYPE}', $productType, $emailBody);
        $emailBody = str_replace('{STOCK_NUMBER}', $stock_number, $emailBody);

        $message = file_get_contents('../email-template/default-email.html');
        $message = str_replace('{EMAIL_SUBJECT}', $emailSubject, $message);
        $message = str_replace('{EMAIL_CONTENT}', $emailBody, $message);
    
        $mailer = new PHPMailer\PHPMailer\PHPMailer();
        $this->configureSMTP($mailer);
        
        $mailer->setFrom($mailFromEmail, $mailFromName);
        $mailer->addAddress($email);
        $mailer->Subject = $emailSubject;
        $mailer->Body = $message;
    
        if ($mailer->send()) {
            return true;
        }
        else {
            return 'Failed to send initial approval email. Error: ' . $mailer->ErrorInfo;
        }
    }
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #   Configure methods
    # -------------------------------------------------------------

    # -------------------------------------------------------------
    #
    # Function: configureSMTP
    # Description: 
    # Sets the SMTP configuration
    #
    # Parameters: 
    # - $mailer (array): The PHP mailer.
    #
    # Returns: None
    #
    # -------------------------------------------------------------
    private function configureSMTP($mailer, $isHTML = true) {
        $emailSetting = $this->emailSettingModel->getEmailSetting(1);
        $mailHost = $emailSetting['mail_host'] ?? MAIL_HOST;
        $smtpAuth = empty($emailSetting['smtp_auth']) ? false : true;
        $mailUsername = $emailSetting['mail_username'] ?? MAIL_USERNAME;
        $mailPassword = !empty($password) ? $this->securityModel->decryptData($emailSetting['mail_password']) : MAIL_PASSWORD;
        $mailEncryption = $emailSetting['mail_encryption'] ?? MAIL_SMTP_SECURE;
        $port = $emailSetting['port'] ?? MAIL_PORT;
        
        $mailer->isSMTP();
        $mailer->isHTML(true);
        $mailer->Host = $mailHost;
        $mailer->SMTPAuth = $smtpAuth;
        $mailer->Username = $mailUsername;
        $mailer->Password = $mailPassword;
        $mailer->SMTPSecure = $mailEncryption;
        $mailer->Port = $port;
    }
    # -------------------------------------------------------------
}
# -------------------------------------------------------------

require_once '../config/config.php';
require_once '../model/database-model.php';
require_once '../model/customer-model.php';
require_once '../model/product-model.php';
require_once '../model/product-category-model.php';
require_once '../model/product-subcategory-model.php';
require_once '../model/sales-proposal-model.php';
require_once '../model/user-model.php';
require_once '../model/company-model.php';
require_once '../model/system-setting-model.php';
require_once '../model/upload-setting-model.php';
require_once '../model/file-extension-model.php';
require_once '../model/notification-setting-model.php';
require_once '../model/body-type-model.php';
require_once '../model/color-model.php';
require_once '../model/contractor-model.php';
require_once '../model/email-setting-model.php';
require_once '../model/work-center-model.php';
require_once '../model/parts-model.php';
require_once '../model/security-model.php';
require_once '../model/pms-catalog-model.php';
require_once '../model/system-model.php';
require '../assets/libs/PHPMailer/src/PHPMailer.php';
require '../assets/libs/PHPMailer/src/Exception.php';
require '../assets/libs/PHPMailer/src/SMTP.php';

$controller = new SalesProposalController(new SalesProposalModel(new DatabaseModel), new CustomerModel(new DatabaseModel), new ProductModel(new DatabaseModel), new BodyTypeModel(new DatabaseModel), new ColorModel(new DatabaseModel), new ProductSubcategoryModel(new DatabaseModel), new ContractorModel(new DatabaseModel), new UserModel(new DatabaseModel, new SystemModel), new CompanyModel(new DatabaseModel), new SystemSettingModel(new DatabaseModel), new UploadSettingModel(new DatabaseModel), new FileExtensionModel(new DatabaseModel), new EmailSettingModel(new DatabaseModel), new WorkCenterModel(new DatabaseModel), new PartsModel(new DatabaseModel), new PMSCatalogModel(new DatabaseModel), new NotificationSettingModel(new DatabaseModel), new SystemModel(), new SecurityModel());
$controller->handleRequest();
?>