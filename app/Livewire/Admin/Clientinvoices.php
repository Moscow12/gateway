<?php

namespace App\Livewire\Admin;

use App\Models\{Producties, invoiceitems, Clients, invoices, ServiceType, companydetail, ClientService, LicenseRenewalRequest};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Clientinvoices extends Component
{
    public $clientId, $invoiceId, $invoice_items, $control_number, $TotalAmount, $Status, $client, $invoice;
    public $serviceTypes, $products;
    public $service_type_id, $product_id, $quantity, $amount, $description;
    public $isEditMode = false, $editItemId;
    public $invoicetotal;
    public $itemType = 'service'; // 'service' or 'product'
    public $company; // Company details
    public $include_vat = true;
    public $vat_rate = 18;
    public $payment_date;

    public $pendingRenewalRequests;
    public $selectedRenewalRequestId;
    public $clientServicesForProcessing;
    public $selectedClientServiceId;
    public $editedDurationMonths;
    public $renewalStartDate;
    public $previewEndDate;

    public function mount($clientId, $invoiceId)
    {
        $this->clientId = $clientId;
        $this->invoiceId = $invoiceId;
        $this->client = Clients::findOrFail($clientId);
        $this->company = companydetail::first();
        $this->loadinvoiceitems($invoiceId);
        $this->loadinvoice($invoiceId);
        $this->serviceTypes = ServiceType::orderBy('name')->get();
        $this->products = Producties::orderBy('productname')->get();
        $this->loadProcessingOptions();
    }

    public function loadProcessingOptions()
    {
        $this->pendingRenewalRequests = LicenseRenewalRequest::where('client_id', $this->clientId)
            ->whereIn('status', [LicenseRenewalRequest::STATUS_PENDING, LicenseRenewalRequest::STATUS_ACKNOWLEDGED])
            ->orderBy('created_at', 'desc')
            ->get();

        $this->clientServicesForProcessing = ClientService::with('serviceType')
            ->where('client_id', $this->clientId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function updatedSelectedRenewalRequestId($value)
    {
        $renewalRequest = $value ? LicenseRenewalRequest::find($value) : null;
        $this->editedDurationMonths = $renewalRequest?->duration_months;
        $this->renewalStartDate = $renewalRequest?->start_date;
        $this->recalculatePreviewEndDate();
    }

    public function updatedEditedDurationMonths()
    {
        $this->recalculatePreviewEndDate();
    }

    protected function recalculatePreviewEndDate()
    {
        $this->previewEndDate = ($this->renewalStartDate && is_numeric($this->editedDurationMonths) && $this->editedDurationMonths > 0)
            ? $this->renewalStartDate->copy()->addMonths((int) $this->editedDurationMonths)
            : null;
    }

    public function processLicense()
    {
        $this->validate([
            'selectedRenewalRequestId' => 'required|exists:license_renewal_requests,id',
            'selectedClientServiceId' => 'required|exists:client_services,id',
            'editedDurationMonths' => 'required|integer|min:1|max:60',
        ], [
            'selectedRenewalRequestId.required' => 'Please select a renewal request to approve.',
            'selectedClientServiceId.required' => 'Please select which service license to mark as processed.',
        ]);

        $renewalRequest = LicenseRenewalRequest::findOrFail($this->selectedRenewalRequestId);
        $durationMonths = (int) $this->editedDurationMonths;

        // Correct the requested duration first (in case the requester made a
        // mistake) so the license is processed against the right end date.
        $renewalRequest->duration_months = $durationMonths;
        $renewalRequest->end_date = $renewalRequest->start_date
            ->copy()
            ->addMonths($durationMonths);
        $renewalRequest->status = LicenseRenewalRequest::STATUS_PROCESSED;
        $renewalRequest->save();

        // The renewal request itself records "processed", but the service
        // returns to "active" so it stays eligible for the next renewal
        // cycle's invoice generation — "processed" is not a resting state
        // for client_services.
        $clientService = ClientService::findOrFail($this->selectedClientServiceId);
        $clientService->status = ClientService::STATUS_ACTIVE;
        $clientService->license_end_date = $renewalRequest->end_date;
        $clientService->next_renewal_date = $renewalRequest->end_date;
        $clientService->save();

        session()->flash('message', 'License processed: renewal request marked as processed and service is active until ' . $renewalRequest->end_date->format('d M Y') . '.');

        $this->selectedRenewalRequestId = null;
        $this->selectedClientServiceId = null;
        $this->editedDurationMonths = null;
        $this->renewalStartDate = null;
        $this->previewEndDate = null;
        $this->loadProcessingOptions();
    }

    public function render()
    {
        return view('livewire.admin.clientinvoices');
    }

    public function loadinvoiceitems($invoiceId)
    {
        $this->invoice_items = invoiceitems::with(['serviceType', 'product'])
            ->where('invoice_id', $invoiceId)
            ->get();
    }

    public function loadinvoice($invoiceId)
    {
        $this->invoice = invoices::findOrFail($invoiceId);
        $this->control_number = $this->invoice->control_number;
        $this->include_vat = $this->invoice->include_vat ?? true;
        $this->vat_rate = $this->invoice->vat_rate ?? 18;
        $this->payment_date = optional($this->invoice->paid_at)->format('Y-m-d') ?? now()->format('Y-m-d');
    }

    public function updatedServiceTypeId($value)
    {
        if ($value) {
            $serviceType = ServiceType::find($value);
            if ($serviceType) {
                $this->amount = $serviceType->base_price;
                $this->quantity = 1;
            }
        }
    }

    public function addItem()
    {
        $rules = [
            'quantity' => 'required|numeric|min:1',
            'amount' => 'required|numeric|min:0',
        ];

        if ($this->itemType === 'service') {
            $rules['service_type_id'] = 'required|exists:service_types,id';
        } else {
            $rules['product_id'] = 'required|exists:products,id';
        }

        $this->validate($rules);

        $data = [
            'invoice_id' => $this->invoiceId,
            'amount' => $this->amount,
            'quantity' => $this->quantity,
            'description' => $this->description,
            'added_by' => Auth::user()->id,
        ];

        if ($this->itemType === 'service') {
            $data['service_type_id'] = $this->service_type_id;
            $data['product_id'] = null;
        } else {
            $data['product_id'] = $this->product_id;
            $data['service_type_id'] = null;
        }

        if ($this->isEditMode && $this->editItemId) {
            $invoiceitem = invoiceitems::findOrFail($this->editItemId);
            $invoiceitem->update($data);
            session()->flash('message', 'Item updated successfully.');
        } else {
            invoiceitems::create($data);
            session()->flash('message', 'Item added successfully.');
        }

        $this->resetItemForm();
        $this->loadinvoiceitems($this->invoiceId);
    }

    public function editItem($id)
    {
        $item = invoiceitems::findOrFail($id);
        $this->isEditMode = true;
        $this->editItemId = $id;
        $this->quantity = $item->quantity;
        $this->amount = $item->amount;
        $this->description = $item->description;

        if ($item->service_type_id) {
            $this->itemType = 'service';
            $this->service_type_id = $item->service_type_id;
            $this->product_id = null;
        } else {
            $this->itemType = 'product';
            $this->product_id = $item->product_id;
            $this->service_type_id = null;
        }
    }

    public function resetItemForm()
    {
        $this->service_type_id = '';
        $this->product_id = '';
        $this->quantity = '';
        $this->amount = '';
        $this->description = '';
        $this->isEditMode = false;
        $this->editItemId = null;
        $this->resetValidation();
    }

    public function delete($id)
    {
        $item = invoiceitems::find($id);
        if ($item) {
            $item->delete();
            session()->flash('message', 'Item deleted successfully.');
        }
        $this->loadinvoiceitems($this->invoiceId);
    }

    public function updateControlNumber()
    {
        $this->validate([
            'control_number' => 'required|string|max:50',
        ]);

        $this->invoice = invoices::findOrFail($this->invoiceId);
        $this->invoice->control_number = $this->control_number;
        $this->invoice->save();

        session()->flash('message', 'Control number updated successfully.');
    }

    public function generateControlNumber()
    {
        $this->control_number = rand(80000000, 999900000) . $this->clientId . Date::now()->format('y');
    }

    public function updateVatSettings()
    {
        $this->invoice = invoices::findOrFail($this->invoiceId);
        $this->invoice->include_vat = $this->include_vat;
        $this->invoice->vat_rate = $this->vat_rate;
        $this->invoice->save();

        session()->flash('message', 'VAT settings updated successfully.');
    }

    public function generateinvoice()
    {
        // Validate control number
        $this->validate([
            'control_number' => 'required|string|max:50',
        ]);

        // Calculate subtotal
        $this->invoicetotal = invoiceitems::where('invoice_id', $this->invoiceId)
            ->select(DB::raw('SUM(amount * quantity) as total'))
            ->first();

        $subtotal = $this->invoicetotal->total ?? 0;

        // Calculate total with or without VAT
        if ($this->include_vat) {
            $vatAmount = $subtotal * ($this->vat_rate / 100);
            $totalAmount = $subtotal + $vatAmount;
        } else {
            $totalAmount = $subtotal;
        }

        $this->invoice = invoices::findOrFail($this->invoiceId);
        $this->invoice->control_number = $this->control_number;
        $this->invoice->TotalAmount = $totalAmount;
        $this->invoice->include_vat = $this->include_vat;
        $this->invoice->vat_rate = $this->vat_rate;
        $this->invoice->ControlNumberExpiretime = now()->addDays(30);
        $this->invoice->controlno_generatedtime = now();
        $this->invoice->Status = 'Active';
        $this->invoice->save();

        // Update invoice items status
        invoiceitems::where('invoice_id', $this->invoiceId)->update([
            'Status' => 'Active',
        ]);

        session()->flash('message', 'Invoice generated successfully.');
        $this->loadinvoiceitems($this->invoiceId);
        $this->loadinvoice($this->invoiceId);
    }

    public function markAsPaid()
    {
        $this->validate([
            'payment_date' => 'required|date|before_or_equal:today',
        ], [
            'payment_date.required' => 'Please select the date the payment was made.',
            'payment_date.before_or_equal' => 'The payment date cannot be in the future.',
        ]);

        $this->invoice = invoices::findOrFail($this->invoiceId);
        $this->invoice->Status = 'Paid';
        $this->invoice->paid_at = $this->payment_date;
        $this->invoice->save();

        session()->flash('message', 'Invoice marked as paid on ' . $this->invoice->paid_at->format('d M Y') . '.');
        $this->loadinvoice($this->invoiceId);
    }
}
