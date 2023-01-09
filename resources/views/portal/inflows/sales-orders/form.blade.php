@extends('_layouts.portal')

@section('content')
<!-- Invoice form -->
<form data-bind="submit: addInvoice">
  <label>Item:</label>
  <input type="text" data-bind="value: newInvoice.item" placeholder="Invoice Number"><br>
  <label>Description:</label>
  <input type="text" data-bind="value: newInvoice.description" placeholder="Customer"><br>
  <label>Quantity:</label>
  <input type="text" data-bind="value: newInvoice.quantity" placeholder="Amount"><br>
  <button type="submit">Add Invoice</button>
</form>

<!-- Invoice table -->
<table>
  <thead>
    <tr>
      <th>Invoice Number</th>
      <th>Customer</th>
      <th>Amount</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody data-bind="foreach: invoices">
    <tr>
      <td data-bind="text: item"></td>
      <td data-bind="text: description"></td>
      <td data-bind="text: quantity"></td>
      <td>
        <a href="#" data-bind="click: $parent.editInvoice">Edit</a>
        <a href="#" data-bind="click: $parent.deleteInvoice">Delete</a>
      </td>
    </tr>
  </tbody>
</table>

@endsection

@section('page-scripts')
<script>
  function InvoiceViewModel() {
  var self = this;
  var salesorders = @json($so->salesOrderItems);

  //var mappedOrders = $.map(salesorders, function(item) { return new ItemLine(item) });
  
  // Observable to hold the data for the new invoice form
  self.newInvoice = {
    item: ko.observable(),
    description: ko.observable(),
    quantity: ko.observable()
  };

  var mappedData = $.map(salesorders, function(soItem) { 
      return {
        item: soItem.item,
        description: soItem.description,
        quantity: soItem.qty
      }
    });
  
  // Observable array to hold the list of invoices
  self.invoices = ko.observableArray(mappedData);
  console.log(mappedData);
  
  // Function to add a new invoice to the list
  self.addInvoice = function() {
    self.invoices.push({
      item: self.newInvoice.item(),
      description: self.newInvoice.description(),
      quantity: self.newInvoice.quantity()
    });
    self.newInvoice.item('');
    self.newInvoice.description('');
    self.newInvoice.quantity('');
  }
  
  self.editInvoice = function(invoice) {
  invoice = ko.toJS(invoice);
  self.newInvoice.item(invoice.item);
  self.newInvoice.description(invoice.description);
  self.newInvoice.quantity(invoice.quantity);
  self.invoices.remove(invoice);
}

  // Function to delete an invoice from the list
  self.deleteInvoice = function(invoice) {
    self.invoices.remove(invoice);
  }
};

// Activate Knockout once the DOM is ready
ko.applyBindings(new InvoiceViewModel());
</script>
@endsection