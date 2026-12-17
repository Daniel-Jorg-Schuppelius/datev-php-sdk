<?php
/*
 * Created on   : Thu Dec 17 2026
 * Author       : Daniel Jörg Schuppelius
 * Author Uri   : https://schuppelius.org
 * Filename     : SmartTransferDocumentStatus.php
 * License      : MIT License
 * License Uri  : https://opensource.org/license/mit
 */

declare(strict_types=1);

namespace Datev\Enums\Online;

/**
 * Verarbeitungsstand eines Dokuments in DATEV SmartTransfer (TRAFFIQX®).
 */
enum SmartTransferDocumentStatus: string {
    case Unknown = 'Unknown';
    case Initial = 'Initial';
    case Converting = 'Converting';
    case Converted = 'Converted';
    case Canceled = 'Canceled';
    case Held = 'Held';
    case RulesPending = 'RulesPending';
    case NoReceiver = 'NoReceiver';
    case Temporary = 'Temporary';
    case Released = 'Released';
    case Processing = 'Processing';
    case TransferInitialization = 'TransferInitialization';
    case Transferring = 'Transferring';
    case Prepared = 'Prepared';
    case SignaturePending = 'SignaturePending';
    case Ready = 'Ready';
    case DeliveryBusy = 'DeliveryBusy';
    case InvitePending = 'InvitePending';
    case InvitePendingHeld = 'InvitePendingHeld';
    case Delivered = 'Delivered';
    case WaitingForApproval = 'WaitingForApproval';
    case WaitingForCapturing = 'WaitingForCapturing';
    case InWorkflowInbound = 'InWorkflowInbound';
    case InWorkflowOutbound = 'InWorkflowOutbound';
    case WorkflowFinishedInbound = 'WorkflowFinishedInbound';
    case InWorkflowInboundAndOutbound = 'InWorkflowInboundAndOutbound';
    case WorkflowFinishedOutbound = 'WorkflowFinishedOutbound';
    case WorkflowFinishedInboundAndOutbound = 'WorkflowFinishedInboundAndOutbound';
    case InWorkflowInboundFinishedOutboundWF = 'InWorkflowInboundFinishedOutboundWF';
    case InWorkflowOutboundFinishedInboundWF = 'InWorkflowOutboundFinishedInboundWF';
    case Capturing = 'Capturing';
    case ConvertingInbound = 'ConvertingInbound';
    case ConvertedInbound = 'ConvertedInbound';
    case ReadyForInboundProcessEngine = 'ReadyForInboundProcessEngine';
    case ReadyForOutboundProcessEngine = 'ReadyForOutboundProcessEngine';
    case InInboundProcessEngine = 'InInboundProcessEngine';
    case InOutboundProcessEngine = 'InOutboundProcessEngine';
    case FinishedInboundProcessEngine = 'FinishedInboundProcessEngine';
    case FinishedOutboundProcessEngine = 'FinishedOutboundProcessEngine';
    case Captured = 'Captured';
    case SDSInitial = 'SDSInitial';
    case SDSReadyForSigning = 'SDSReadyForSigning';
    case SDSSigning = 'SDSSigning';
    case SDSReadyForVerifying = 'SDSReadyForVerifying';
    case SDSVerifying = 'SDSVerifying';
    case SDSReadyForCompress = 'SDSReadyForCompress';
    case SDSCompressing = 'SDSCompressing';
    case SDSReadyForDataStorage = 'SDSReadyForDataStorage';
    case SDSDataStoring = 'SDSDataStoring';
    case SDSReadyForArchiving = 'SDSReadyForArchiving';
    case SDSArchiving = 'SDSArchiving';
    case SDSReadyForAccounting = 'SDSReadyForAccounting';
    case SDSAccounting = 'SDSAccounting';
    case SDSReadyForMessaging = 'SDSReadyForMessaging';
    case SDSMessaging = 'SDSMessaging';
    case SDSReadyForTimestamping = 'SDSReadyForTimestamping';
    case SDSTimestamping = 'SDSTimestamping';
    case UploadedInbound = 'UploadedInbound';
    case PreparingInboundDelivery = 'PreparingInboundDelivery';
    case TransferDataFormatInit = 'TransferDataFormatInit';
    case TransferDataFormatStarted = 'TransferDataFormatStarted';
    case TransferDataFormatFinished = 'TransferDataFormatFinished';
    case RequestForDataFormat = 'RequestForDataFormat';
    case DataFormatCreated = 'DataFormatCreated';
    case WaitingForExternalApproval = 'WaitingForExternalApproval';
    case ReadyForCapturingClarifying = 'ReadyForCapturingClarifying';
    case InCapturingClarifying = 'InCapturingClarifying';
    case FinishedCapturingClarifying = 'FinishedCapturingClarifying';
    case ReadyForClarifying = 'ReadyForClarifying';
    case InClarifying = 'InClarifying';
    case FinishedClarifying = 'FinishedClarifying';
    case SetupCS = 'SetupCS';
    case ErrorCS = 'ErrorCS';
    case Error = 'Error';
    case ErrorDS = 'ErrorDS';
    case ErrorSDS = 'ErrorSDS';
    case ErrorContent = 'ErrorContent';
    case ErrorDuplicate = 'ErrorDuplicate';
    case ErrorPS = 'ErrorPS';
    case ErrorDataFormat = 'ErrorDataFormat';
    case ErrorInbox = 'ErrorInbox';
    case ErrorConfirmed = 'ErrorConfirmed';
    case TestDocumentDeleted = 'TestDocumentDeleted';
    case InitialWebEDI = 'InitialWebEDI';
    case PendingWebEDI = 'PendingWebEDI';
    case OZGREClassified = 'OZGREClassified';
}
