# Summary of Purchases (SLP)

The Summary of Purchases report is available under **Reports → Tax Reports**. Choose a taxable month to list payment requests with related vouchers dated within that month.

Each payment request produces one row. Voucher amounts are aggregated by payment request. If a voucher is allocated across requests, its tax and purchase amounts are apportioned using the voucher-to-request allocation amount. The taxable month uses the voucher invoice date, falling back to the voucher date.

Vendor TIN, name, and primary address come from the vendor record. Net purchase, taxable, exempt, zero-rated, and input-tax amounts come from the related vouchers. Service purchases are identified from the linked journal entry's VAT category or expense type; capital-goods purchases use the capital-goods expense type, and other taxable purchases are reported in the remaining category. The tax-rate column is fixed at 12%.

The report can be exported to Excel.
