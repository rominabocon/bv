# Bright Vessel Helm — Airtable Base Documentation

This document describes the schema for the **Bright Vessel Helm** Airtable base.

**Total Tables:** 35

## Table of Contents

1. [Accounts](#accounts)
2. [Transactions](#transactions)
3. [Sub-transactions](#sub-transactions)
4. [Expense accounts](#expense-accounts)
5. [Expense account keywords](#expense-account-keywords)
6. [Division allocations](#division-allocations)
7. [Categories](#categories)
8. [Category months](#category-months)
9. [Category years](#category-years)
10. [Divisions](#divisions)
11. [Division months](#division-months)
12. [Division years](#division-years)
13. [Staff](#staff)
14. [Staff periods](#staff-periods)
15. [Customers](#customers)
16. [Customer Forecasts](#customer-forecasts)
17. [Months](#months)
18. [Years](#years)
19. [Invoices](#invoices)
20. [Invoice line items](#invoice-line-items)
21. [Products and services](#products-and-services)
22. [Content Calendar](#content-calendar)
23. [Import transactions](#import-transactions)
24. [Bright Plugins Orders](#bright-plugins-orders)
25. [QB Customer Export](#qb-customer-export)
26. [QB Customer Transactions Back Up](#qb-customer-transactions-back-up)
27. [Freedcamp projects](#freedcamp-projects)
28. [Key Assets](#key-assets)
29. [Deals](#deals)
30. [Import woocommerce subscriptions](#import-woocommerce-subscriptions)
31. [Subscription products](#subscription-products)
32. [Timezones](#timezones)
33. [SDR Calls](#sdr-calls)
34. [SDR Contacts](#sdr-contacts)
35. [SDR Companies](#sdr-companies)

---

## Accounts

**Table ID:** `tblR9DERrsnIwblGh`

**Number of Fields:** 16

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 *Name | singleLineText | Single line text |
| **Institution | singleLineText | Single line text |
| **Last Successful Update | dateTime | Date & Time |
| **Plaid Account ID | singleLineText | Single line text |
| **USD | currency | Currency — Symbol: $ |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Created date | createdTime | Created time |
| First autonumber to check for duplicates | rollup | Rollup — Returns: Number |
| Account record ID | formula | Formula — Formula: `RECORD_ID()` |
| ℹ️ Account name | formula | Formula — Formula: `{fldysiMpIE8UxRk8F}` |
| First transaction date | rollup | Rollup — Returns: Date |
| Most recent transaction date | rollup | Rollup — Returns: Date |
| Duplicate | checkbox | Checkbox |
| Disconnecting account | checkbox | Checkbox |
| Transactions count | count | Count |
| Disconnected | checkbox | Checkbox |

### Views

- **📖 All accounts** (grid)
- **🔨 Test** (grid)

---

## Transactions

**Table ID:** `tblcRSO2VMHE49PJr`

**Number of Fields:** 121

**Views:** 34

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 *Name | singleLineText | Single line text |
| **Date | date | Date |
| Staff period | multipleRecordLinks | Link to **Staff periods** (single) |
| Staff period record ID | formula | Formula — Formula: `IF(   {fldk4d90o0zNmzGEq},   {fldk4d90o0zNmzGEq},   IF(     {fldM6TksdrsCgtt4O},     {fldM6TksdrsCgt...` |
| **Account | multipleRecordLinks | Link to **Accounts** |
| **Plaid TX ID | singleLineText | Single line text |
| **USD | currency | Currency — Symbol: $ |
| Payment for invoice | multipleRecordLinks | Link to **Invoices** |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Type | formula | Formula — Formula: `IF(   {fldaQ6geXm1R09g4G} > 0,   "Revenue",   "Expense" )` |
| Expense account | multipleRecordLinks | Link to **Expense accounts** (single) |
| Expense account # division allocations | multipleLookupValues | Lookup |
| Expense account record ID | rollup | Rollup — Returns: Single line text |
| = Division | formula | Formula — Formula: `IF(   {fldCkkOPmrG1xqpoh} = "Yes",   {fldR3v44uxnIV1ABg},   IF(     {fld1Uo3xU9eG642Ra},     {fld1Uo...` |
| [ ] | formula | Formula — Formula: `" "` |
| Last modified data fields | lastModifiedTime | Last modified time |
| Created date | createdTime | Created time |
| Matched expense account keywords | multilineText | Long text |
| Matched multiple expense account's keywords | checkbox | Checkbox |
| Couldn't match expense account | checkbox | Checkbox |
| = Month | formula | Formula — Formula: `IF(   {fldzFkza3gwt0QL1u},   DATETIME_FORMAT({fldzFkza3gwt0QL1u}, "YY-MM MMM") )` |
| # sub-transactions | count | Count |
| ℹ️ Account | formula | Formula — Formula: `{fldDLDfpZf8LJtsLd}` |
| ℹ️ Name | formula | Formula — Formula: `{fld6sstO7kUfP8XEX}` |
| ℹ️ Date | formula | Formula — Formula: `{fldzFkza3gwt0QL1u}` |
| ℹ️ Amount | formula | Formula — Formula: `{fldaQ6geXm1R09g4G}` |
| Expense account category | multipleLookupValues | Lookup |
| [Stripe] ORIG ID: | formula | Formula — Formula: `MID({fld6sstO7kUfP8XEX}, FIND("ORIG ID:", {fld6sstO7kUfP8XEX}) + 8, 10)` |
| [Stripe] TRACE# | formula | Formula — Formula: `MID({fld6sstO7kUfP8XEX}, FIND("TRACE#:", {fld6sstO7kUfP8XEX}) + 7, 15)` |
| Division override | multipleRecordLinks | Link to **Divisions** (single) |
| Transfer | checkbox | Checkbox |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Date (Xd) | formula | Formula — Formula: `ROUNDDOWN(VALUE(DATETIME_FORMAT({fldC9AJDckidfuH73}, 'X')) / 60 / 60 / 24, 0)` |
| 🗓️ Month | formula | Formula — Formula: `IF(   {fld5qhBK2QRFuwyK1},   {fld5qhBK2QRFuwyK1} )` |
| Staff record ID | rollup | Rollup — Returns: Single line text |
| Sub-transaction staff | rollup | Rollup — Returns: Single line text |
| Sub-transaction staff and transaction staff mismatch? | formula | Formula — Formula: `IF(   AND(     {fldtThxrr13tjWMdw} != "",     {fld8BtPI2N2FvFGaO} != "",     {fldtThxrr13tjWMdw} != ...` |
| Date -1 month (Xd) | formula | Formula — Formula: `ROUNDDOWN(VALUE(DATETIME_FORMAT(DATEADD({fldC9AJDckidfuH73}, -1, 'months'), 'X')) / 60 / 60 / 24, 0)` |
| Completed initial merchant match | checkbox | Checkbox |
| Checked for duplicates | checkbox | Checkbox |
| Is duplicate | checkbox | Checkbox |
| Autonumber | autoNumber | Auto number |
| Account's first autonumber to check for duplicates | multipleLookupValues | Lookup |
| Is first to check for duplicates? | formula | Formula — Formula: `IF(   {fldgTQeMAPfvFVGqD} = {fldNBMRlUif1P438C},   "Yes" )` |
| Send duplicate alert | checkbox | Checkbox |
| Account record ID | rollup | Rollup — Returns: Single line text |
| Transaction record ID | formula | Formula — Formula: `RECORD_ID()` |
| Duplicate group | formula | Formula — Formula: `{fld6sstO7kUfP8XEX} & " " & {fldzFkza3gwt0QL1u} & " " & {fldaQ6geXm1R09g4G} & " " & {fldDLDfpZf8LJts...` |
| Expense needs tagging? | formula | Formula — Formula: `IF(   {fldjGwKgH354Ggkh0} = "Expense",   IF(     OR(       {flduujiEWa7sMPO0B} = 1,       {fldmkXBRl...` |
| ℹ️ Month | formula | Formula — Formula: `{fld5qhBK2QRFuwyK1}` |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   ROUNDDOWN({fldaQ6geXm1R09g4G}, 2) != ROUNDDOWN({fld9YDgKAqT5yiK4B}, 2),   "USD, " ) & IF(   {f...` |
| Month | multipleRecordLinks | Link to **Months** (single) |
| Staff resource | multipleLookupValues | Lookup |
| Resource (from Staff period) | multipleLookupValues | Lookup |
| Customer | multipleRecordLinks | Link to **Customers** (single) |
| Forecast | checkbox | Checkbox |
| = **USD | formula | Formula — Formula: `IF(   AND(     {fld2jAfeyYldb9Nk2},     {fldZYAnn7EQ7FgdxN} = 1,     {fldvfUNj4ObxbUGdL} & "" != "" ...` |
| Customer of Division (from Customer) | multipleLookupValues | Lookup |
| Is a customer forecast transaction? | formula | Formula — Formula: `IF(   AND(     {fld2jAfeyYldb9Nk2} != "",     {fldZYAnn7EQ7FgdxN} = 1   ),   "Yes" )` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldWJWaqzuQCOagC6} = 0,     {fldItbNDlbuH8TvsU} != ""   ),   "Yes" )` |
| Customer Forecast | multipleRecordLinks | Link to **Customer Forecasts** (single) |
| # months from this month | formula | Formula — Formula: `IF(   {fldzFkza3gwt0QL1u},   (12 * (DATETIME_FORMAT({fldzFkza3gwt0QL1u}, 'YY') - DATETIME_FORMAT(TOD...` |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| 🔖 Delete | formula | Formula — Formula: `IF(   OR(     AND(       {fldZYAnn7EQ7FgdxN} = 1,       {fld2jAfeyYldb9Nk2} = ""     )   ),   "Yes" ...` |
| Amount (Customer Forecast) | multipleLookupValues | Lookup |
| Division (Customer Forecast) | multipleLookupValues | Lookup |
| Forecast frequency | multipleLookupValues | Lookup |
| Customer (Customer Forecast) | multipleLookupValues | Lookup |
| Test hold | checkbox | Checkbox |
| Name (Customer) (Customer Forecast) | multipleLookupValues | Lookup |
| Last modified | lastModifiedTime | Last modified time |
| Personal | multipleLookupValues | Lookup |
| Manual cost month | multipleRecordLinks | Link to **Months** (single) |
| Staff's earliest cost period start | multipleLookupValues | Lookup |
| Staff's latest cost period end | multipleLookupValues | Lookup |
| End date (Xd) (from Manual cost month) | rollup | Rollup — Returns: Number |
| Start date (Xd) (from Manual cost month) | rollup | Rollup — Returns: Number |
| **Category | singleSelect | Single select — Options: Uncategorized |
| Manual staff period | multipleRecordLinks | Link to **Staff periods** (single) |
| Staff period record ID (Staff period) | rollup | Rollup — Returns: Single line text |
| Staff period record ID (Manual Staff period) | rollup | Rollup — Returns: Single line text |
| ℹ️ Staff period | formula | Formula — Formula: `IF(   {fldYK76KROV7M9Knb},   {fldYK76KROV7M9Knb},   IF(     {fld5ifpvAkvpkXAUz},     {fld5ifpvAkvpkX...` |
| Imported transaction | multipleRecordLinks | Link to **Import transactions** (single) |
| Accrual type | singleSelect | Single select — Options: Master, Spread |
| Accrual start month | multipleRecordLinks | Link to **Months** (single) |
| Accrual end month | multipleRecordLinks | Link to **Months** (single) |
| Accrual spread transactions | multipleRecordLinks | Link to **Transactions** |
| Accrual master transaction | multipleRecordLinks | Link to **Transactions** (single) |
| **USD (Accrual master) | multipleLookupValues | Lookup |
| # spread transactions to create | formula | Formula — Formula: `IF(   AND(     {fldgXxvJpUeK795e1} = "Yes",     {fldpthCBsJW5iErqs} & "" != "",     {fld9TSUGoDa2Wkg...` |
| # spread transactions linked | count | Count |
| # months from this month (Accrual start month) | rollup | Rollup — Returns: Number |
| # months from this month (Accrual end month) | rollup | Rollup — Returns: Number |
| # spread transactions linked (Accrual master) | multipleLookupValues | Lookup |
| 🔖 Rebuild accrual forecast | formula | Formula — Formula: `IF(   {fldPmQx7QQdsJS66Z} = 0,   IF(     AND(       {fldHmJHSumwPGfHaH} = "Master",       OR(       ...` |
| Division record ID | rollup | Rollup — Returns: Single line text |
| Has valid accrual master configuration? | formula | Formula — Formula: `IF(   AND(     {fldHmJHSumwPGfHaH} = "Master",     {fldkvyobqgTQWF6EF},     {fldqNLN7w5cRBDEnL},    ...` |
| Toggle accrual build | checkbox | Checkbox |
| Amount per spread transaction | formula | Formula — Formula: `IF(   {fldgXxvJpUeK795e1} = "Yes",   ROUNDDOWN({fldaQ6geXm1R09g4G} / {fldsuahjY23jfUTHt}, 2) )` |
| Is personal expense? | formula | Formula — Formula: `IF(   OR(     {fldelvLifOy6hpZ2c} = 1,     {fldkv9E9C7TJSJTyr} = "W2 - Salary",     {fldmkXBRlMk8UCc...` |
| Year (from Month) | multipleLookupValues | Lookup |
| Duplicate account | multipleLookupValues | Lookup |
| Transaction to copy from | multipleRecordLinks | Link to **Transactions** (single) |
| Transaction to copy to | multipleRecordLinks | Link to **Transactions** (single) |
| **Institution (from **Account) | multipleLookupValues | Lookup |
| Account + Institution | formula | Formula — Formula: `{fldDLDfpZf8LJtsLd} & " (" & {fld4adEsbbUWG6q62} & ")"` |
| Transaction record ID (from Transaction to copy from) | multipleLookupValues | Lookup |
| Expense needs tagging? (from Transaction to copy from) | multipleLookupValues | Lookup |
|  No match | checkbox | Checkbox |
| Too many matches | checkbox | Checkbox |
| Finished copying from duplicate | checkbox | Checkbox |
| Expense account (from Transaction to copy from) | multipleLookupValues | Lookup |
| Staff (from Transaction to copy from) | multipleLookupValues | Lookup |
| Transfer (from Transaction to copy from) | multipleLookupValues | Lookup |
| Manual cost month (from Transaction to copy from) | multipleLookupValues | Lookup |
| Division (from Transaction to copy from) | multipleLookupValues | Lookup |
| Noting to copy or prefer original | checkbox | Checkbox |
| Disconnecting account | multipleLookupValues | Lookup |
| Disconnected account | multipleLookupValues | Lookup |
| Is matched in a duplicate pair? | formula | Formula — Formula: `IF(   OR(     {fldYQpai60cTmtCOW},     {flddQnZfETUs9PdFf}   ),   "Yes" )` |

### Views

- **📖 All transactions** (grid)
- **🔍 Created today** (grid)
- **🔍 Modified today** (grid)
- **🔍 Bank** (grid)
- **🔍 Expenses** (grid)
- **🔍 Revenue** (grid)
- **🔍 No expense account** (grid)
- **🔍 Stripe** (grid)
- **🔍 Checked for duplicates** (grid)
- **🔍 Is duplicate** (grid)
- **🔖 Expenses: Match merchant** (grid)
- **🔖 Expense accounts: Create sub-transactions** (grid)
- **🔖 Staff periods: Create sub-transactions** (grid)
- **🔖 Revenue: Create sub-transaction** (grid)
- **🔖 Match to staff period** (grid)
- **🔖 Match to staff period (Manual)** (grid)
- **🔖 Check for duplicates** (grid)
- **🔖 Send duplicate alert** (grid)
- **🔖 Copy fields** (grid)
- **⚙️ Fields to copy** (grid)
- **✅ Toggled** (grid)
- **🔖 Rebuild accrual forecast** (grid)
- **🔖 Link to Duplicate Account transcation** (grid)
- **🔨 Test** (grid)
- **🔍 Personal transactions 2024** (grid)
- **🔍 Personal transactions 2025** (grid)
- **🔨 Expense accrual** (grid)
- **🔨 Test W2** (grid)
- **🔍 Linked to Duplicate Account (Bank account)** (grid)
- **🔍 Disconnecting account** (grid)
- **🔍 Disconnected account** (grid)
- **➡️ Sync out** (grid)
- **🔴 Remove Stripe imported duplicates** (grid)
- **📆 2022-2023** (grid)

---

## Sub-transactions

**Table ID:** `tblZB62v4t9HhsPAx`

**Number of Fields:** 68

**Views:** 13

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | formula | Formula — Formula: `IF(   {fldr1wd5I2IsyfYFN},   {fldr1wd5I2IsyfYFN} & " / " )  &  IF(   {fldknpl6i2DpBB5Nk},   {fldknpl...` |
| Transaction | multipleRecordLinks | Link to **Transactions** (single) |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| Amount | formula | Formula — Formula: `IF(   {fldr1wd5I2IsyfYFN} = "Revenue",   {fldJ9q2GUHmE6rdTn},   IF(     {fldBoex5GvSFwes1x},     IF(...` |
| Expense account | multipleRecordLinks | Link to **Expense accounts** (single) |
| Division allocation | multipleRecordLinks | Link to **Division allocations** (single) |
| Month | multipleRecordLinks | Link to **Months** |
| = Month | formula | Formula — Formula: `IF(   {fldoz9xuwoAA8SHlG},   {fldoz9xuwoAA8SHlG},   IF(     {fldr7mR3bPUBEkAKx},     DATETIME_FORMAT...` |
| Division month | multipleRecordLinks | Link to **Division months** (single) |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fldix8TrkBg4gthay} = 0,{fldLx2s1jxZ3LbKL7}),"Yes")` |
| = Division month | formula | Formula — Formula: `IF(   AND(     {fldqTrVfWau1oR3Ho},     {fldoz9xuwoAA8SHlG}   ),   {fldoz9xuwoAA8SHlG} & " (" & {fld...` |
| % division allocation | multipleLookupValues | Lookup |
| Expense account (from Transaction) | multipleLookupValues | Lookup |
| Transaction name | multipleLookupValues | Lookup |
| Transaction date | multipleLookupValues | Lookup |
| Transaction account | multipleLookupValues | Lookup |
| Transaction plaid tx id | multipleLookupValues | Lookup |
| Transaction amount | multipleLookupValues | Lookup |
| Transaction type | multipleLookupValues | Lookup |
| Autonumber | autoNumber | Auto number |
| ℹ️ Division | formula | Formula — Formula: `{fldqTrVfWau1oR3Ho}` |
| Transaction division | multipleLookupValues | Lookup |
| = Division | formula | Formula — Formula: `IF(   {fldr1wd5I2IsyfYFN} = "Revenue",   {fldRdxCPReC90hbfd},   {fldqTrVfWau1oR3Ho} )` |
| = Type | formula | Formula — Formula: `IF(   {fldr1wd5I2IsyfYFN},   TRIM({fldr1wd5I2IsyfYFN} & ""),   IF(     OR(       {fldBn79R7FSzyHZ6K}...` |
| Transfer | multipleLookupValues | Lookup |
| Expense account category | multipleLookupValues | Lookup |
| = Category month | formula | Formula — Formula: `IF(   AND(     {fldBrXqEGOZipqTDd},     {fldpDfDixxAfOCPmU}   ),   {fldBrXqEGOZipqTDd} & " (" & {fld...` |
| Category month | multipleRecordLinks | Link to **Category months** (single) |
| Staff period | multipleRecordLinks | Link to **Staff periods** (single) |
| Expense type | multipleLookupValues | Lookup |
| # months from this month | formula | Formula — Formula: `IF(   {fldNpT9yB0off9CWI},   {fldNpT9yB0off9CWI},   (12 * (DATETIME_FORMAT({fldr7mR3bPUBEkAKx}, 'YY'...` |
| # months from this month (from Month) | multipleLookupValues | Lookup |
| Forecast type | formula | Formula — Formula: `IF(   {fldBoex5GvSFwes1x},   "Actual",   "Forecast" )` |
| Created date | createdTime | Created time |
| Month start date | multipleLookupValues | Lookup |
| = Date | formula | Formula — Formula: `IF(   {fldn2Lkzt84meuufd},   {fldn2Lkzt84meuufd},   IF(     {fldyKHHzFIq1OhFAj},     {fldyKHHzFIq1Oh...` |
| Staff period monthly cost | multipleLookupValues | Lookup |
| Staff period record ID | rollup | Rollup — Returns: Single line text |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Staff period category | multipleLookupValues | Lookup |
| = Category | formula | Formula — Formula: `IF(   {fldPE3uVhgh0v3Y4V},   {fldPE3uVhgh0v3Y4V},   IF(     {fldYixGVH0QFFPoUs},     {fldYixGVH0QFFP...` |
| Staff period staff | multipleLookupValues | Lookup |
| Month end date | multipleLookupValues | Lookup |
| Is in forecast? | formula | Formula — Formula: `IF(   AND(     {fldK2OkjPPDWQ1bpU} = 0,     OR(       {fldlsEdAJjOE2uA8c} = "Revenue",       AND(   ...` |
| 🔖 Delete? | formula | Formula — Formula: `IF(   AND(     {fldBoex5GvSFwes1x} = "",     {fldGz27NS1EYylwKV} = "",     {fldBn79R7FSzyHZ6K} = "" ...` |
| Start date # months from this month | multipleLookupValues | Lookup |
| End date # months from this month | multipleLookupValues | Lookup |
| Is outside of staff period months? | formula | Formula — Formula: `IF(   OR(     {fldawe1d2mMU3MYma} > {fldfopkyqK8rurQbf},     {fldawe1d2mMU3MYma} < {fldmbWgkaWr9Q5tg...` |
| = Year | formula | Formula — Formula: `IF(   {fldr7mR3bPUBEkAKx},   DATETIME_FORMAT({fldr7mR3bPUBEkAKx}, "YYYY") )` |
| Year | multipleRecordLinks | Link to **Years** (single) |
| Transaction staff | multipleLookupValues | Lookup |
| = Staff | formula | Formula — Formula: `IF(   {fldklY9uh0MhkN11I},   {fldklY9uh0MhkN11I},   {fldWS2DcPt0eB2hZd} )` |
| = Division year | formula | Formula — Formula: `IF(   AND(     {fldqTrVfWau1oR3Ho},     {fld3YAXE4EbtEJ2ha}   ),   {fldqTrVfWau1oR3Ho} & " " & {fld3...` |
| Division year | multipleRecordLinks | Link to **Division years** |
| Sub-transaction record ID | formula | Formula — Formula: `RECORD_ID()` |
| Toggle copy fields | checkbox | Checkbox |
| Capabilities | multipleLookupValues | Lookup |
| Staff Resource | multipleLookupValues | Lookup |
| Type | singleSelect | Single select — Options: Revenue, Expense |
| Is staff cost actuals (+/-) (No W2)? | formula | Formula — Formula: `IF(   AND(     {fldBn79R7FSzyHZ6K} != "",     {fldknpl6i2DpBB5Nk} = "Actual",     {fldawe1d2mMU3MYma...` |
| Staff was unlinked? | formula | Formula — Formula: `IF(   AND(     {fldklY9uh0MhkN11I} = "",     {fldBn79R7FSzyHZ6K} != ""   ),   "Yes" )` |
| Staff period resource | multipleLookupValues | Lookup |
| Personal | multipleLookupValues | Lookup |
| Is personal expense? | formula | Formula — Formula: `IF(   OR(     {fldvZK0CQwxE1LKIk} = 1,     {fldbQkfv0upO4v2Ce} = "W2 - Salary",     {fldGz27NS1EYylw...` |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   VALUE({fld3YAXE4EbtEJ2ha}) >= 2016,    IF(     {fldoz9xuwoAA8SHlG} != {fldpDfDixxAfOCPmU},    ...` |
| Accounting transaction | formula | Formula — Formula: `IF(   {fldK2OkjPPDWQ1bpU} = 1,   "Transfer",   IF(     OR(       {fldqqfMZWFMuuPa1Q} = 0,       {fld...` |
| Is a customer forecast transaction? | multipleLookupValues | Lookup |
| Accrual type (Transaction) | multipleLookupValues | Lookup |

### Views

- **📖 All sub-transactions** (grid)
- **🔍 Expenses** (grid)
- **🔍 Revenue** (grid)
- **🔖 Copy fields** (grid)
- **✅ Toggled** (grid)
- **⚙️ Fields to copy** (grid)
- **🔖 Unlink from staff period** (grid)
- **🔖 Delete** (grid)
- **🔨 Test** (grid)
- **🔨 Test 2 (Appraisal)** (grid)
- **2025 personal** (grid)
- **🔍 Personal** (grid)
- **🔍 Personal copy** (grid)

---

## Expense accounts

**Table ID:** `tblRfk5UoB79FDbnD`

**Number of Fields:** 22

**Views:** 4

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Category | multipleRecordLinks | Link to **Categories** (single) |
| Category section | multipleLookupValues | Lookup |
| # division allocations | count | Count |
| ⚖️ Division allocations | rollup | Rollup — Returns: Single line text |
| 🔖 Copy fields? | formula | Formula — Formula: `IF(   OR(     1 = 99   ),   "Yes" )` |
| = Name | formula | Formula — Formula: `{fldof6nNDuwGdNM7J}` |
| Personal | checkbox | Checkbox |
| Is evenly split? | formula | Formula — Formula: `IF(   {fldrzsGeNgv1Cz3d2} = 1,   "Evenly split" )` |
| # Unique division allocations | rollup | Rollup — Returns: Number |
| Expense account keywords | multipleRecordLinks | Link to **Expense account keywords** |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Total transactions | rollup | Rollup — Returns: Currency |
| Expense account record ID | formula | Formula — Formula: `RECORD_ID()` |
| Transaction names (all) | multipleLookupValues | Lookup |
| Transaction names (unique, string) | rollup | Rollup — Returns: Single line text |
| Division allocations | multipleRecordLinks | Link to **Division allocations** |
| Total ratios | rollup | Rollup — Returns: Number |
| Total allocations | rollup | Rollup — Returns: Percent |
| # transactions | count | Count |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Action | singleSelect | Single select — Options: Find matching transactions |

### Views

- **Grid view** (grid)
- **🔖 Match single-transaction merchant to other transactions by name** (grid)
- **🔴 🔖 Copy fields** (grid)
- **🔨 Test** (grid)

---

## Expense account keywords

**Table ID:** `tblO5QHaMOVhsRz2h`

**Number of Fields:** 9

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Keyword | singleLineText | Single line text |
| Expense account | multipleRecordLinks | Link to **Expense accounts** |
| Expense account name | multipleLookupValues | Lookup |
| Is expense account name? | formula | Formula — Formula: `IF(   AND(     {fld9Tvc26cQGrnJZy} != "",     {fld9Tvc26cQGrnJZy} = {fldmqqvNCx7u1IOxi}   ),     "Ye...` |
| # expense accounts | count | Count |
| Too many expense accounts? | formula | Formula — Formula: `IF(   {fldI9qtEEFH5N7rFX} > 1,   "Yes" )` |
| Expense account record ID | rollup | Rollup — Returns: Single line text |
| Last modified | lastModifiedTime | Last modified time |
| Created date | createdTime | Created time |

### Views

- **📖 All expense account keywords** (grid)
- **🔍 Searchable** (grid)
- **❗️ Delete** (grid)

---

## Division allocations

**Table ID:** `tblv9OeOTHk7w1eBP`

**Number of Fields:** 24

**Views:** 4

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | formula | Formula — Formula: `IF(   {fldI4eRbxj29I2Xzg},    {fldI4eRbxj29I2Xzg},    IF(     {fldC6A09pZZgwdbFn},      {fldC6A09pZZ...` |
| Expense account | multipleRecordLinks | Link to **Expense accounts** (single) |
| Personal (Expense account) | multipleLookupValues | Lookup |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| ℹ️ Division | formula | Formula — Formula: `{fldxL2hvnrGKDzlWA}` |
| ℹ️ Display list item | formula | Formula — Formula: `IF(   {fldBjNKQCnZ3zcpiK} > 0,   {fldOeKfdzmCQbYjzW} & " " & REPT(" ", 24 - LEN({fldOeKfdzmCQbYjzW})...` |
| Is staff period? | formula | Formula — Formula: `IF(   {fldC6A09pZZgwdbFn},   "Yes" )` |
| Staff period | multipleRecordLinks | Link to **Staff periods** (single) |
| 🔖 Copy fields? | formula | Formula — Formula: `IF(   OR(     {fldMdMMGmT2DH8bDp} != {fld3MVUa2o4tjxhSA}   ),   "Yes" )` |
| Ratio | number | Number — Precision: 0 decimals |
| Expense account total allocations | multipleLookupValues | Lookup |
| ℹ️ Allocation | formula | Formula — Formula: `IF(   {fldBjNKQCnZ3zcpiK},   IF(     {fldW1e7jSRd7vqCqg} = "Expense account",     {fldBjNKQCnZ3zcpiK...` |
| Expense account record ID | rollup | Rollup — Returns: Single line text |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Staff period total allocations | multipleLookupValues | Lookup |
| Division record ID | rollup | Rollup — Returns: Single line text |
| Is expense account? | formula | Formula — Formula: `IF(   {fldI4eRbxj29I2Xzg},   "Yes" )` |
| Type | formula | Formula — Formula: `IF(   {fldI4eRbxj29I2Xzg},   "Expense account",   IF(     {fldC6A09pZZgwdbFn},     "Staff period"   ...` |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Staff (Staff period) | rollup | Rollup — Returns: Single line text |
| = Staff | formula | Formula — Formula: `IF(   {fldT2LeMLdr9tBNoX},   {fldT2LeMLdr9tBNoX} )` |
| Staff period record ID | rollup | Rollup — Returns: Single line text |
| 🔖 Delete? | formula | Formula — Formula: `IF(   AND(     {fldI4eRbxj29I2Xzg} = "",     {fldC6A09pZZgwdbFn} = ""   ),   "Yes" )` |
| Staff period category | multipleLookupValues | Lookup |

### Views

- **📖 All division allocations** (grid)
- **🔖 Copy fields** (grid)
- **🔖 Delete** (grid)
- **🔨 Test** (grid)

---

## Categories

**Table ID:** `tblCDTywwZxu5xjKj`

**Number of Fields:** 14

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Section | singleSelect | Single select — Options: Income, Payroll, Expenses, Processing Fees, Professional Fees, ... +2 more |
| Expense accounts | multipleRecordLinks | Link to **Expense accounts** |
| Category months | multipleRecordLinks | Link to **Category months** |
| Staff periods | multipleRecordLinks | Link to **Staff periods** |
| Category years | multipleRecordLinks | Link to **Category years** |
| Years (from Category years) | multipleLookupValues | Lookup |
| Mandatory category years | formula | Formula — Formula: `IF(   {fldtoygjc5QWVl4cr},   {fldtoygjc5QWVl4cr} & " 2021, " &   {fldtoygjc5QWVl4cr} & " 2022, " &  ...` |
| = Category years | formula | Formula — Formula: `IF(   {fldJVkmz47iKgivGM},   {fldJVkmz47iKgivGM} &    IF(     {fldDsRIZD8RSuAidz},     ", " & {fldDs...` |
| Linked category years (non-mandatory) | rollup | Rollup — Returns: Single line text |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fldmthBq7QxbrpSsj} != {fldXtgTS7jdwjKqxO},"Category years, ")` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fldlKm21YimKKUxit} = 0,{fld35FI5rien7t6jC}),"Yes")` |
| Section # | formula | Formula — Formula: `SWITCH(   {fldEy0io5UMuF87D9},   "Income", "1 - Income",   "Payroll", "2 - Payroll",   "Expenses", "...` |

### Views

- **Normal View** (grid)
- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Category months

**Table ID:** `tbluyv2FSXyUNozGD`

**Number of Fields:** 20

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Category | multipleRecordLinks | Link to **Categories** (single) |
| 🔖 Copy fields? | formula | Formula — Formula: `IF(   OR(     {fldGmaDgjiqjyDOoN} != {fldbzxYNmrJ4AY2Tl},     {fldQlEbpxRpeFoIHU} != {fldmPA7fgRNSbV...` |
| Month | multipleRecordLinks | Link to **Months** (single) |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| = Category | formula | Formula — Formula: `IF(   {fldbzxYNmrJ4AY2Tl},   {fldbzxYNmrJ4AY2Tl},   {fldRACHk3AKs6wP29} )` |
| Category (Sub-transactions) | rollup | Rollup — Returns: Single line text |
| Total amount (actuals) | rollup | Rollup — Returns: Currency |
| Month (Sub-transactions) | rollup | Rollup — Returns: Single line text |
| = Month | formula | Formula — Formula: `IF(   {fldsahXwxm4yJWNYE},   {fldsahXwxm4yJWNYE},   {fld3mgNFK5W1M2mjE} )` |
| Total amount (forecast) | rollup | Rollup — Returns: Currency |
| Category year | multipleRecordLinks | Link to **Category years** |
| = Year | rollup | Rollup — Returns: Single line text |
| = Category Year | formula | Formula — Formula: `IF(   AND(     {fldGmaDgjiqjyDOoN},     {fldROVQCTuHkjNGYM}   ),   {fldGmaDgjiqjyDOoN} & " " & {fldR...` |
| Year | multipleRecordLinks | Link to **Years** (single) |
| Section | multipleLookupValues | Lookup |
| Category month record ID | formula | Formula — Formula: `RECORD_ID()` |
| Section # | multipleLookupValues | Lookup |
| Start date (Month) | multipleLookupValues | Lookup |
| End date (Month) | multipleLookupValues | Lookup |

### Views

- **📖 All category months** (grid)
- **🔖 Copy fields** (grid)
- **🔨 Test** (grid)

---

## Category years

**Table ID:** `tblPrcc1YAUF3Va7i`

**Number of Fields:** 16

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Category | multipleRecordLinks | Link to **Categories** (single) |
| Year | multipleRecordLinks | Link to **Years** (single) |
| Has data? | multipleLookupValues | Lookup |
| Date status (Year) | multipleLookupValues | Lookup |
| Section | multipleLookupValues | Lookup |
| = Category | formula | Formula — Formula: `IF(   {fldvdvLKO3KfUhE3T},   {fldvdvLKO3KfUhE3T},   IF(     {fldGEVDqSLS9fDUcI},     {fldGEVDqSLS9fD...` |
| = Year | formula | Formula — Formula: `IF(   {fld4PbKGGyZ9XfLv5},   {fld4PbKGGyZ9XfLv5},   IF(     {fldv4SLRxXPwTlCPF},     {fldv4SLRxXPwTl...` |
| Total amount (actuals) | formula | Formula — Formula: `IF(   {fldyHigMGJY717QzJ} & "",   {fldyHigMGJY717QzJ},   {fldh3psvVD4NbEw0N} )` |
| Total amount (actuals, category months) | rollup | Rollup — Returns: Currency |
| Total amount (manual) | currency | Currency — Symbol: $ |
| Total amount (forecast) | rollup | Rollup — Returns: Currency |
| Category months | multipleRecordLinks | Link to **Category months** |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   OR(     {fldCFeG67M6jI3V9H} != {fldvdvLKO3KfUhE3T},     {fldSbvNHvQ8ft8btY} != {fld4PbKGGyZ9Xf...` |
| Category (Category months) | rollup | Rollup — Returns: Single line text |
| Year (Category months) | rollup | Rollup — Returns: Single line text |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Divisions

**Table ID:** `tblFL0RHOoxSAqkJ3`

**Number of Fields:** 15

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Division months | multipleRecordLinks | Link to **Division months** |
| Months from Division months | multipleLookupValues | Lookup |
| Division allocations | multipleRecordLinks | Link to **Division allocations** |
| Division record ID | formula | Formula — Formula: `RECORD_ID()` |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Invoice from address | richText | Rich text |
| Invoices | multipleRecordLinks | Link to **Invoices** |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Division Years | multipleRecordLinks | Link to **Division years** |
| Customers | multipleRecordLinks | Link to **Customers** |
| Customer Forecasts | multipleRecordLinks | Link to **Customer Forecasts** |
| Transactions 2 | multipleRecordLinks | Link to **Transactions** |
| Import transactions | multipleRecordLinks | Link to **Import transactions** |
| Content Calendar | multipleRecordLinks | Link to **Content Calendar** |

### Views

- **📖 All divisions** (grid)
- **🔨 Test** (grid)

---

## Division months

**Table ID:** `tblCadysB1KSkhw4x`

**Number of Fields:** 21

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Name (Formula) | formula | Formula — Formula: `IF(   AND(     {fldMVZIPsyp1HpcpO},     {fldWzTYYncVs4dQPh}   ),   {fldMVZIPsyp1HpcpO} & " (" & {fld...` |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| Month | multipleRecordLinks | Link to **Months** |
| Expenses | rollup | Rollup — Returns: Currency |
| Expenses (no Personal) | rollup | Rollup — Returns: Currency |
| Month start date | multipleLookupValues | Lookup |
| = Year | multipleLookupValues | Lookup |
| Friendly name | multipleLookupValues | Lookup |
| Year (from Month) | multipleLookupValues | Lookup |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Profit | formula | Formula — Formula: `{flddBAeqvbN3ZBCk4} + {fldOK0cbjVYySU15P}` |
| Appraisal Profit | formula | Formula — Formula: `{flddBAeqvbN3ZBCk4} + {fldvPTIhbu0mqmSKn}` |
| Revenue | rollup | Rollup — Returns: Currency |
| Margin | formula | Formula — Formula: `{fldp4sv11qLyh4yZB} / {flddBAeqvbN3ZBCk4}` |
| Appraisal Margin | formula | Formula — Formula: `IF(   {flddBAeqvbN3ZBCk4},   {fldfEEjwkXqdJG042} / {flddBAeqvbN3ZBCk4} )` |
| = Division year | formula | Formula — Formula: `IF(   AND(     {fldWzTYYncVs4dQPh},     {fldIMt53bmlQypUVR}   ),   {fldWzTYYncVs4dQPh} & " " & {fldI...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   OR(     {fldmZg809j5HUaR3R} != {flddV9nJ4XO4nVQIs},     {fldIMt53bmlQypUVR} != {fldYcJb4pdRRw9...` |
| Division year | multipleRecordLinks | Link to **Division years** |
| Year | multipleRecordLinks | Link to **Years** (single) |
| [ ] | formula | Formula — Formula: `" "` |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Division years

**Table ID:** `tblzruylOGSwWE7iN`

**Number of Fields:** 14

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| Year | multipleRecordLinks | Link to **Years** |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   OR(     {fldkJeQ08TVl6vskm} != {fldRELelaWJINdDNJ},     {fldTzWmT377EyxHpP} != {fldSJcX6Sz1dOy...` |
| Year (Division months) | rollup | Rollup — Returns: Single line text |
| = Year | formula | Formula — Formula: `IF(   {fldkJeQ08TVl6vskm},   {fldkJeQ08TVl6vskm},   {fldw663Wjpeodflhw} )` |
| = Division | formula | Formula — Formula: `IF(   {fldTzWmT377EyxHpP},   {fldTzWmT377EyxHpP},   {fldUGxiiIkP7KehAc} )` |
| Division (Division months) | rollup | Rollup — Returns: Single line text |
| Revenue | rollup | Rollup — Returns: Currency |
| Expenses | rollup | Rollup — Returns: Currency |
| Profit | formula | Formula — Formula: `{fldpHs6LwRoPhuZHa} + {fldnGokrYJRap0Z5P}` |
| Margin | formula | Formula — Formula: `IF(   {fldpHs6LwRoPhuZHa},   {fldgdW3Rw5GnAxPCt} / {fldpHs6LwRoPhuZHa} )` |
| Division months | multipleRecordLinks | Link to **Division months** |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |

### Views

- **Grid view** (grid)

---

## Staff

**Table ID:** `tblVOTzTi5tay9ugH`

**Number of Fields:** 32

**Views:** 10

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Staff periods | multipleRecordLinks | Link to **Staff periods** |
| Email | email | Email |
| Title | singleSelect | Single select — Options: CEO, Creative Director, Graphic Designer, Office Manager, Plugin Developer, ... +14 more |
| Capabilities | multipleSelects | Multiple select — Options: PD, PM, GD, QA, WP, ... +13 more |
| Resource | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Active status | rollup | Rollup — Returns: Single line text |
| Is active? | rollup | Rollup — Returns: Single line text |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Division allocations | multipleRecordLinks | Link to **Division allocations** |
| Staff record ID | formula | Formula — Formula: `RECORD_ID()` |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| ℹ️ Amount (from Transactions) | multipleLookupValues | Lookup |
| Earliest cost period start | rollup | Rollup — Returns: Date |
| Latest cost period end | rollup | Rollup — Returns: Date |
| Deals | multipleRecordLinks | Link to **Deals** |
| Content Calendar (Assigned to) | multipleRecordLinks | Link to **Content Calendar** |
| Available for Content | checkbox | Checkbox |
| Timezone | multipleRecordLinks | Link to **Timezones** (single) |
| # hours from GMT/UTC | multipleLookupValues | Lookup |
| Region | multipleLookupValues | Lookup |
| Local time | multipleLookupValues | Lookup |
| Local day | formula | Formula — Formula: `IF(   {fldDejgsVdqAw0xL8},   DATETIME_FORMAT({fldDejgsVdqAw0xL8}, 'dddd') )` |
| Local day type | formula | Formula — Formula: `IF(   {fldadQcZHaBoBcBcz},   IF(     OR(       {fldadQcZHaBoBcBcz} = "Saturday",       {fldadQcZHaBo...` |
| Local YYYY-MM-DD | multipleLookupValues | Lookup |
| Record ID (PM) | singleLineText | Single line text |
| First name | formula | Formula — Formula: `IF(   FIND(" ", {fldtw6ivwXpCh648W}),   LEFT({fldtw6ivwXpCh648W}, FIND(" ", {fldtw6ivwXpCh648W}) - 1...` |
| Avatar | multipleAttachments | Attachment |
| [Edit staff] | formula | Formula — Formula: `"https://airtable.com/appvZbvaTBXiTscty/pag6xYgWeZLbekbBH/" & RECORD_ID() & "?home=pagzUzYtp5Mkoa43d...` |
| SDR Calls | multipleRecordLinks | Link to **SDR Calls** |
| Ext. platform names | singleLineText | Single line text |
| 🔍 Names to match | formula | Formula — Formula: `IF(   {fldtw6ivwXpCh648W},   {fldtw6ivwXpCh648W} )  & IF(   {fldnnupgQfgo3Lvj0},   ", " & {fldnnupgQ...` |

### Views

- **🔖 Create staff period + expense account** (grid)
- **➡️ Sync** (grid)
- **All Staff - JD** (grid)
- **Freelancers** (grid)
- **Time Capacity** (grid)
- **Title** (grid)
- **Resources** (grid)
- **Teams** (grid)
- **🔨 Test** (grid)
- **Staff Totals** (grid)

---

## Staff periods

**Table ID:** `tblljT1ZaX9AarbB7`

**Number of Fields:** 45

**Views:** 5

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | formula | Formula — Formula: `{fldxRjtmnTP7THuQQ} & IF(   {fldnOLFF4ckrXzXjF},    " ("    & {fld3PxogclccGRQOl}   & ")" )` |
| Category | multipleRecordLinks | Link to **Categories** (single) |
| Resource | singleSelect | Single select — Options: Hourly, Salary |
| Staff | multipleRecordLinks | Link to **Staff** |
| Monthly cost | currency | Currency — Symbol: $ |
| Resource (from Staff) | multipleLookupValues | Lookup |
| Teams | multipleSelects | Multiple select — Options: Bright Hosting, Bright Plugins, Bright Vessel, Creative, Endeavor, ... +3 more |
| Time capacity | number | Number — Precision: 0 decimals |
| Start month | multipleRecordLinks | Link to **Months** (single) |
| End month | multipleRecordLinks | Link to **Months** (single) |
| Start date | formula | Formula — Formula: `{fld5H93QCGYhplA3d}` |
| End date | formula | Formula — Formula: `IF(   {fld5rBftA0BgcLFkd},   {fld5rBftA0BgcLFkd},   DATETIME_PARSE(     DATETIME_FORMAT(       DATEA...` |
| Start month start date | multipleLookupValues | Lookup |
| Start month start date (Xd) | multipleLookupValues | Lookup |
| End month end date | multipleLookupValues | Lookup |
| End month end date (Xd) | multipleLookupValues | Lookup |
| Division allocations | multipleRecordLinks | Link to **Division allocations** |
| ℹ️ Division allocations | rollup | Rollup — Returns: Single line text |
| Date status | formula | Formula — Formula: `IF(     AND({fldwAudpIPtunVNEv}, {fldnhPGvxzWxBfUm4}),      IF(         {fldnhPGvxzWxBfUm4} < {fldVP...` |
| Total ratios | rollup | Rollup — Returns: Number |
| Total allocations | rollup | Rollup — Returns: Percent |
| Autonumber | autoNumber | Auto number |
| Dates | formula | Formula — Formula: `IF(   {fldFX7SPIT8SLiJpv} = "",   "⚪️ Select start month",   UPPER(DATETIME_FORMAT({fldFX7SPIT8SLiJp...` |
| Start date (Xd) | formula | Formula — Formula: `ROUNDDOWN(VALUE(DATETIME_FORMAT({fldFX7SPIT8SLiJpv}, 'X')) / 60 / 60 / 24, 0)` |
| End date (Xd) | formula | Formula — Formula: `ROUNDDOWN(VALUE(DATETIME_FORMAT({fld9AXosmaD7nTqKB}, 'X')) / 60 / 60 / 24, 0)` |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Staff record ID | rollup | Rollup — Returns: Single line text |
| Staff period record ID | formula | Formula — Formula: `RECORD_ID()` |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Start date # months from this month | formula | Formula — Formula: `(12 * (DATETIME_FORMAT({fldFX7SPIT8SLiJpv}, 'YY') - DATETIME_FORMAT(TODAY(), 'YY'))) - (DATETIME_FOR...` |
| End date # months from this month | formula | Formula — Formula: `(12 * (DATETIME_FORMAT({fld9AXosmaD7nTqKB}, 'YY') - DATETIME_FORMAT(TODAY(), 'YY'))) - (DATETIME_FOR...` |
| Min # month from forecast sub-transactions | rollup | Rollup — Returns: Number |
| Max # month from forecast sub-transactions | rollup | Rollup — Returns: Number |
| Forecast months do not match staff period months? | formula | Formula — Formula: `IF(   OR(     {fldiEdhCzmbuz0Jaw} != {fld7YofcNaLgHpQzv},     {fld4tKQjn04s7CRnF} != {fldq4qDGUO0rHj...` |
| Today (Xd) | formula | Formula — Formula: `ROUNDDOWN(VALUE(DATETIME_FORMAT(TODAY(), 'X')) / 60 / 60 / 24, 0) ` |
| Total transactions | formula | Formula — Formula: `{fldHONrOnTI34TCkJ} + {fldGHOVcLo87ENKaU}` |
| # transactions | formula | Formula — Formula: `{fldloy2yjsASS8Roc} + {fldLssnkFaG4TrxZ1}` |
| Avg. monthly transaction | formula | Formula — Formula: `{fldPmHT9Hv55hI15m} / {fldH1sBhOGXj8WvZV}` |
| Capabilities | multipleLookupValues | Lookup |
| Staff Resource | multipleLookupValues | Lookup |
| Manual transactions | multipleRecordLinks | Link to **Transactions** |
| Total transactions (Transactions) | rollup | Rollup — Returns: Currency |
| Total transactions (Manual Transactions) | rollup | Rollup — Returns: Currency |
| # transactions (Transactions) | count | Count |
| # transactions (Manual Transactions) | count | Count |

### Views

- **📖 All staff periods** (grid)
- **🔖 Create division allocations** (grid)
- **🔖 Create forecast of staff period** (grid)
- **🔨 Test** (grid)
- **➡️ Sync to PM** (grid)

---

## Customers

**Table ID:** `tblxVTqUY4FSwgj0q`

**Number of Fields:** 68

**Views:** 9

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | formula | Formula — Formula: `IF(   AND(     {fld8kDIfopALW0uRU},     {fldu8OgG29cWtvzuT},     {fld8kDIfopALW0uRU} != {fldu8OgG29c...` |
| First Name | singleLineText | Single line text |
| Last Name | singleLineText | Single line text |
| Company name | singleLineText | Single line text |
| Name (Backup) | singleLineText | Single line text |
| Woocommerce billing last name | multipleLookupValues | Lookup |
| Woocommerce billing first name | multipleLookupValues | Lookup |
| Stripe Customer First Name | multipleLookupValues | Lookup |
| Stripe Customer Last Name | multipleLookupValues | Lookup |
| Woocommerce full name | formula | Formula — Formula: `IF(   {fldVCQ8z4sgAPvL1I},   {fldVCQ8z4sgAPvL1I} & " " & {fldkZEM3YPUSTiCQW}  )` |
| Stripe full name | formula | Formula — Formula: `IF(   {fldarVerhPhg4jIgo},   {fldarVerhPhg4jIgo} & " " & {fldmc64snd1J3V9kN}  )` |
| New name formula | formula | Formula — Formula: `IF(   AND(     {fld8kDIfopALW0uRU},     {fldu8OgG29cWtvzuT}   ),   {fld8kDIfopALW0uRU} & " (" & {fld...` |
| = First name | formula | Formula — Formula: `IF(   {fldVCQ8z4sgAPvL1I},   {fldVCQ8z4sgAPvL1I},   IF(     {fldarVerhPhg4jIgo},     {fldarVerhPhg4j...` |
| = Last name | formula | Formula — Formula: `IF(   {fldkZEM3YPUSTiCQW},   {fldkZEM3YPUSTiCQW},   IF(     {fldmc64snd1J3V9kN},     {fldmc64snd1J3V...` |
| Title | formula | Formula — Formula: `IF(   {fldu8OgG29cWtvzuT},   {fldu8OgG29cWtvzuT},   IF(     {fldIOjVVtQBZ49EUF},     {fldIOjVVtQBZ49...` |
| Street address | multilineText | Long text |
| City | singleLineText | Single line text |
| State | singleLineText | Single line text |
| Country | singleLineText | Single line text |
| Zip | singleLineText | Single line text |
| Phone | phoneNumber | Phone number |
| Email | email | Email |
| Invoices | multipleRecordLinks | Link to **Invoices** |
| Invoice address | formula | Formula — Formula: `IF(   {fldu8OgG29cWtvzuT},   {fldu8OgG29cWtvzuT} ) & IF(   AND(     {fldu8OgG29cWtvzuT},     {fldaqE...` |
| Created date | createdTime | Created time |
| [Edit customer] | button | Button |
| Edit customer URL | formula | Formula — Formula: `"https://airtable.com/appvZbvaTBXiTscty/pagHmoXGpcIF1yO10/" & RECORD_ID()` |
| Recurring invoice interval | singleSelect | Single select — Options: 1 month, 2 months, 3 months, 6 months, 12 months |
| Recurring invoice template | multipleRecordLinks | Link to **Invoices** (single) |
| Recurring from date | date | Date |
| Payment method | singleSelect | Single select — Options: Stripe payment link, Bank transfer |
| Recurring end date | date | Date |
| Autosend recurring invoices | checkbox | Checkbox |
| 🔖 Generate recurring invoice | formula | Formula — Formula: `IF(   {fldZyP0c3MP070chP},   IF(     AND(       {fldMi1r2CPl1baIk6} = "Yes",       {fldKnp4XuDzKx34y...` |
| # months interval | formula | Formula — Formula: `IF(   {fldZyP0c3MP070chP},   VALUE(LEFT({fldZyP0c3MP070chP}, 2)) )` |
| Recurring payment terms | singleSelect | Single select — Options: Due on receipt, Net 15, Net 30 |
| Can generate recurring invoice? | formula | Formula — Formula: `IF(   AND(     {fldrCddeSKKQNCer8},     {fldR0ky1wN2KyE5sk} != "",     {fld7mreBL4XaE2zK0} != "",   ...` |
| Today matches recurring date? | formula | Formula — Formula: `IF(   {fldZyP0c3MP070chP},   IF(     AND(       TODAY() >= {fldrCddeSKKQNCer8},       OR(         {f...` |
| 🚦 Recurring invoice status | formula | Formula — Formula: `IF(   {fldrCddeSKKQNCer8},   IF(     {fldMi1r2CPl1baIk6},     IF(       {fldK8dQcmVVkWpqRp},       "...` |
| Recurring invoice template record ID | rollup | Rollup — Returns: Single line text |
| Stripe Customer ID | singleLineText | Single line text |
| Invoice CC email addresses | email | Email |
| Last sent invoice | multipleLookupValues | Lookup |
| Last recurring invoice date | formula | Formula — Formula: `IF(     IS_BEFORE({fldrCddeSKKQNCer8}, TODAY()),     DATEADD(         {fldrCddeSKKQNCer8},         F...` |
| Next recurring invoice date in sequence | formula | Formula — Formula: `IF(     AND(         {fldrCddeSKKQNCer8},         {fld04pXfmqdftPjAm},         OR(             {fld7...` |
| How long until next recurring invoice? | formula | Formula — Formula: `IF(   {fldK8dQcmVVkWpqRp},   TONOW({fldK8dQcmVVkWpqRp}) )` |
| Customer record ID | formula | Formula — Formula: `RECORD_ID()` |
| Last autogenerated invoice record ID | multipleLookupValues | Lookup |
| Next recurring invoice date | formula | Formula — Formula: `IF(     {fldrCddeSKKQNCer8},      DATEADD(         IF(             IS_BEFORE({fldrCddeSKKQNCer8}, TO...` |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Customer of Division | multipleRecordLinks | Link to **Divisions** (single) |
| Customer Forecasts | multipleRecordLinks | Link to **Customer Forecasts** |
| Woocommerce customer ID | singleLineText | Single line text |
| Forecast sources | multipleLookupValues | Lookup |
| Deals | multipleRecordLinks | Link to **Deals** |
| Woocommerce billing company | multipleLookupValues | Lookup |
| Full name | formula | Formula — Formula: `IF(   {fld2ByVRjRGYn2mDJ},   {fld2ByVRjRGYn2mDJ} &    IF(     {fldzAhdj2HZP6selC}, " " & {fldzAhdj2H...` |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fld2ByVRjRGYn2mDJ} != {fldcdDoc7yskVvRWQ},"First name, ") & IF({fldzAhdj2HZP6selC} != {fld0J3PhI...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fldVyh5hInFDSVych} = 0,{fldDadL3adVteT9pR}),"Yes")` |
| ℹ️ Forecast sources (Unique) | rollup | Rollup — Returns: Single line text |
| Total invoiced in last 90 days | rollup | Rollup — Returns: Number |
| Total forecast in next 90 days | rollup | Rollup — Returns: Currency |
| Most recently invoiced by division | multipleLookupValues | Lookup |
| Invoice count in last 90 days | rollup | Rollup — Returns: Number |
| Average invoice amount in last 90 days | formula | Formula — Formula: `{fld9We6Q2tlNI5eRC} / {fldAFyoWQ2OddQJeI}` |
| Forecast amount (Monthly, Enabled) | multipleLookupValues | Lookup |
| Average invoice amount (30 days) | formula | Formula — Formula: `{fld9We6Q2tlNI5eRC} / 3` |

### Views

- **📖 All customers** (grid)
- **📁 Invoicing** (grid)
- **🔍 Created today** (grid)
- **🔖 Send recurring invoice today** (grid)
- **🔖 Copy fields** (grid)
- **🔨 Test** (grid)
- **🔨 Revenue forecast** (grid)
- **➡️ Sync out** (grid)
- **[DEV] Stripe Forecasts** (grid)

---

## Customer Forecasts

**Table ID:** `tblSymoAnVYhS7wWQ`

**Number of Fields:** 102

**Views:** 17

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | formula | Formula — Formula: `IF(   {fld6udgiuY9BL89bP},   {fld6udgiuY9BL89bP} & " / " ) & IF(   {fldOrWocLBFKrxap7},   {fldOrWocL...` |
| Customer | multipleRecordLinks | Link to **Customers** (single) |
| Woocommerce subscription ID | singleLineText | Single line text |
| Forecast start date | formula | Formula — Formula: `IF(   {fld7jlXk36MwHxVRd} = "Enabled",   IF(     {fldCfz6ZgrAw43eOK},     {fldgdnDND0ejgbvEV},     {...` |
| 🔖 Re-build forecast | formula | Formula — Formula: `IF(   AND(     OR(       {fldEn1SZAsrGu2S0k} = "Yes",       {fldDhgAI0VyWjnyuC} = "Yes"     ),     {...` |
| Forecast end date | formula | Formula — Formula: `IF(   {fldDxjeQ9yMD8rQnZ},   IF(     {fldwhZYoKuXIXB0x3},     IF(       OR(         IS_BEFORE({fldts...` |
| Start date | date | Date |
| End date | date | Date |
| Next annual payment date | formula | Formula — Formula: `IF(   AND(     {fldCfz6ZgrAw43eOK},     {fldPzYgT0GjzNfMnh} = "Annual"   ),   IF(     AND(       {fl...` |
| Woocommerce billing email | email | Email |
| Stripe Subscription ID | singleLineText | Single line text |
| Forecast last month | multipleRecordLinks | Link to **Months** (single) |
| Forecast last month end date | multipleLookupValues | Lookup |
| Forecast mode | singleSelect | Single select — Options: Enabled, Disabled |
| Latest forecast transaction date | rollup | Rollup — Returns: Date |
| Forecast start date (Xd) | formula | Formula — Formula: `IF(   {fldDxjeQ9yMD8rQnZ},   ROUNDDOWN(VALUE(DATETIME_FORMAT({fldDxjeQ9yMD8rQnZ}, 'X')) / 60 / 60 / ...` |
| Forecast end date (Xd) | formula | Formula — Formula: `IF(   {fldzA4Lws3qvMVjSL},   ROUNDDOWN(VALUE(DATETIME_FORMAT({fldzA4Lws3qvMVjSL}, 'X')) / 60 / 60 / ...` |
| Forecast source | singleSelect | Single select — Options: Manual, Stripe, WooCommerce |
| Forecast expected latest forecast transaction date | formula | Formula — Formula: `IF(   {fldzA4Lws3qvMVjSL},   DATEADD(DATEADD({fldzA4Lws3qvMVjSL}, 1, 'days'), -1, 'months') )` |
| Forecast Division | multipleRecordLinks | Link to **Divisions** (single) |
| Forecast frequency | singleSelect | Single select — Options: Monthly, Annual |
| Forecast amount | currency | Currency — Symbol: $ |
| Earliest forecast transaction date | rollup | Rollup — Returns: Date |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Forecast transaction IDs | multipleLookupValues | Lookup |
| Total forecast revenue | rollup | Rollup — Returns: Currency |
| # forecast transactions | count | Count |
| Is valid? | formula | Formula — Formula: `IF(   AND(     {fld6udgiuY9BL89bP},     {fldOrWocLBFKrxap7},     {fldgB1oCtLAGISJxb},     {fldPzYgT0...` |
| Customer record ID | rollup | Rollup — Returns: Single line text |
| Division record ID | rollup | Rollup — Returns: Single line text |
| Start date (1st day, min next month) | formula | Formula — Formula: `IF(   {fldCfz6ZgrAw43eOK} != "",   IF(     AND(       "/* Start date month is on or before this mont...` |
| # forecast transactions expected 🔨 | formula | Formula — Formula: `IF(   {fldPzYgT0GjzNfMnh} = "Monthly",   IF(     AND(       {fldDxjeQ9yMD8rQnZ},        {fldzA4Lws3q...` |
| Forecast date status | formula | Formula — Formula: `IF(   AND(     {fldDxjeQ9yMD8rQnZ} != "",      {fldzA4Lws3qvMVjSL} != ""   ),    IF(     IS_BEFORE({...` |
| Forecast transaction date (last 1) | multipleLookupValues | Lookup |
| 1st day, next month | formula | Formula — Formula: `DATEADD(DATETIME_PARSE(DATETIME_FORMAT(TODAY(), "YYYY-MM-01")), 1, "month")` |
| Max forecast end date | formula | Formula — Formula: `DATEADD(DATEADD(DATEADD(DATETIME_PARSE(DATETIME_FORMAT(TODAY(), "YYYY-MM-01"), "YYYY-MM-DD"), 1, "mo...` |
| Toggle re-build forecast | checkbox | Checkbox |
| Forecast should rebuild? | formula | Formula — Formula: `IF(   AND(     {fldn4LPi7kJLM5NVj} = "Yes",     OR(       AND(         {fld7jlXk36MwHxVRd} = "Enable...` |
| Is enabled? | formula | Formula — Formula: `IF(   {fld7jlXk36MwHxVRd} = "Enabled",   "Yes" )` |
| Forecast should delete? | formula | Formula — Formula: `IF(   AND(     AND(       OR(         {fld7jlXk36MwHxVRd} != "Enabled",         {fldn4LPi7kJLM5NVj} ...` |
| Woocommerce subscription status | singleLineText | Single line text |
| Woocommerce customer ID | singleLineText | Single line text |
| Woocommerce next payment date | date | Date |
| Woocommerce billing period | singleLineText | Single line text |
| Woocommerce billing first name | singleLineText | Single line text |
| Woocommerce billing last name | singleLineText | Single line text |
| Woocommerce billing company | singleLineText | Single line text |
| = Forecast frequency | formula | Formula — Formula: `IF(   {fldiCImjPBOObjvLT} != "",   SWITCH(     {fldiCImjPBOObjvLT},     "year", "Annual",     "month...` |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldPzYgT0GjzNfMnh} != {fldd9XDczxnvii3NO},   "Forecast frequency, " ) & IF(   {fld7jlXk36MwHx...` |
| Toggle copy fields | checkbox | Checkbox |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldc8ujQWVitWMY7s} = 0,     {fldS4pz9GlegrQgV1}   ),   "Yes" )` |
| = Forecast mode | formula | Formula — Formula: `IF(   {fld6vF4KykZ6uDHOQ} != "",   SWITCH(     {fld6vF4KykZ6uDHOQ},     "wc-active", "Enabled",     ...` |
| Created date | createdTime | Created time |
| Name (Customer) | multipleLookupValues | Lookup |
| Stripe Subscription Status | singleLineText | Single line text |
| Stripe Billing Cycle Start | date | Date |
| Stripe Billing Cycle End | date | Date |
| Stripe Subscription Currency | singleLineText | Single line text |
| Stripe Subscription Frequency | singleLineText | Single line text |
| Stripe Customer ID | singleLineText | Single line text |
| Stripe Customer Email | email | Email |
| Stripe Customer Name | singleLineText | Single line text |
| Stripe Manually Imported | checkbox | Checkbox |
| Subscription status | formula | Formula — Formula: `IF(   AND(     IS_AFTER({fldDxjeQ9yMD8rQnZ}, TODAY())   ),   "Live",   "Off" )` |
| Subscription type | singleSelect | Single select — Options: Retainer |
| Forecast amount (Monthly) | formula | Formula — Formula: `IF(   {fldPzYgT0GjzNfMnh} = "Monthly",   {fld34DjFS5VKleHWI},   IF(     {fldPzYgT0GjzNfMnh} = "Annua...` |
| Last modified end date | lastModifiedTime | Last modified time |
| Date cancelled | formula | Formula — Formula: `IF(   AND(     {fldihgoGFh3nqoS9Z},     {fldMD8wBWrEl01AzX}   ),   {fldMD8wBWrEl01AzX} )` |
| Stripe Customer First Name | formula | Formula — Formula: `IF(   {fldLUgVseT1e8EnkE},   LEFT({fldLUgVseT1e8EnkE}, FIND(" ", {fldLUgVseT1e8EnkE} & " ") - 1)  )` |
| Stripe Customer Last Name | formula | Formula — Formula: `IF(   {fldSMT1tFoJBoZFCv},   TRIM(SUBSTITUTE({fldLUgVseT1e8EnkE}, {fldSMT1tFoJBoZFCv}, "")) )` |
| Woocommerce full name | formula | Formula — Formula: `IF(   {fldKPqRO2Nn6LVXOb},   {fldKPqRO2Nn6LVXOb} & " " & {fldRwI2MKyzMAmtD9} )` |
| Woocommerce billing address | multilineText | Long text |
| Import woocommerce subscriptions | multipleRecordLinks | Link to **Import woocommerce subscriptions** |
| Last modified forecast fields | lastModifiedTime | Last modified time |
| = Churn month | formula | Formula — Formula: `IF(   {fldihgoGFh3nqoS9Z},   DATETIME_FORMAT({fldihgoGFh3nqoS9Z}, "YY-MM MMM") )` |
| Churn month | multipleRecordLinks | Link to **Months** (single) |
| Active months | multipleRecordLinks | Link to **Months** (single) |
| Start date (Xd) | formula | Formula — Formula: `IF(   {fldCfz6ZgrAw43eOK},   ROUNDDOWN(VALUE(DATETIME_FORMAT({fldCfz6ZgrAw43eOK}, 'X')) / 60 / 60 / ...` |
| End date (Xd) | formula | Formula — Formula: `IF(   {fldihgoGFh3nqoS9Z},   ROUNDDOWN(VALUE(DATETIME_FORMAT({fldihgoGFh3nqoS9Z}, 'X')) / 60 / 60 / ...` |
| Active months end date (Xd) | formula | Formula — Formula: `IF(   OR(     AND(       "/* Is set to end */",       {fldIl77PtlU1kPuci}     ),     AND(       "/* ...` |
| Active months start date (Xd) | formula | Formula — Formula: `IF(   {fldCyZOUMupS8lRC2},   ROUNDDOWN(VALUE(DATETIME_FORMAT({fldCyZOUMupS8lRC2}, 'X')) / 60 / 60 / ...` |
| 🔖 Link active months | formula | Formula — Formula: `IF(   AND(     {fldcrZHCSzek9TuyL} & "" = "",     {fld5GSbOktnKPdRjU} & "" != "",     {fldXZRqgHHoF8...` |
| Active months end month | formula | Formula — Formula: `IF(   OR(     {fldzA4Lws3qvMVjSL},     {fldihgoGFh3nqoS9Z}   ),   DATETIME_FORMAT(   IF(     {fldzA4...` |
| Active months start month | formula | Formula — Formula: `IF(   OR(     {fldCfz6ZgrAw43eOK}   ),   DATETIME_FORMAT({fldCfz6ZgrAw43eOK}, "YY-MM MMM") ) ` |
| Active months earliest month | multipleLookupValues | Lookup |
| Active months latest month | multipleLookupValues | Lookup |
| Has duplicates? (from Import woocommerce subscriptions) | multipleLookupValues | Lookup |
| Active months start month start date | formula | Formula — Formula: `IF(   {fldCfz6ZgrAw43eOK},   DATETIME_PARSE(DATETIME_FORMAT({fldCfz6ZgrAw43eOK}, "YYYY-MM-01"), "YYY...` |
| Active months end month end date | formula | Formula — Formula: `IF(   {fldihgoGFh3nqoS9Z},   DATEADD(DATEADD(DATETIME_PARSE(DATETIME_FORMAT({fldihgoGFh3nqoS9Z}, "YY...` |
| Stripe Product name | singleLineText | Single line text |
| Address line 1 | singleLineText | Single line text |
| Address line 2 | singleLineText | Single line text |
| City | singleLineText | Single line text |
| State | singleLineText | Single line text |
| Post code | singleLineText | Single line text |
| Country | singleLineText | Single line text |
| Woocommerce Product name(s) | singleLineText | Single line text |
| Product name(s) | formula | Formula — Formula: `IF(   {fldUYhTQWazLv6QJc},   {fldUYhTQWazLv6QJc} ) & IF(   AND(     {fldUYhTQWazLv6QJc},     {flddvU...` |
| Subscription products | multipleRecordLinks | Link to **Subscription products** |
| Subscription products [abc] | formula | Formula — Formula: `IF(FIND("a", LOWER({flduygkpIrkM1XPxk})), "a", "") & IF(FIND("b", LOWER({flduygkpIrkM1XPxk})), "b", ...` |
| Product name(s) [abc] | formula | Formula — Formula: `IF(FIND("a", LOWER({fld0EzpVnUW3Z0mbS})), "a", "") & IF(FIND("b", LOWER({fld0EzpVnUW3Z0mbS})), "b", ...` |
| Last modified Toggle copy fields | lastModifiedTime | Last modified time |

### Views

- **📖 All customer forecasts** (grid)
- **🟢 Enabled** (grid)
- **🟢 Valid** (grid)
- **🔖 Find or create customer** (grid)
- **🔖 [Stripe] Find or create customer** (grid)
- **🔖 Copy fields** (grid)
- **🔖 Re-build forecast** (grid)
- **🔖 Link active months** (grid)
- **🔖 Update active months** (grid)
- **✅ Toggled** (grid)
- **🔨 Duplicate Woocommerce?** (grid)
- **🔨 Churn** (grid)
- **🔨 Test** (grid)
- **[DEV] Stripe** (grid)
- **🔍 Cancelled** (grid)
- **🔖 Stripe: Get product name** (grid)
- **🔖 Woocommerce: Get product name** (grid)

---

## Months

**Table ID:** `tblAk4aAjoqiRCdFQ`

**Number of Fields:** 70

**Views:** 6

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Start date | date | Date |
| End date | date | Date |
| = Previous month | formula | Formula — Formula: `IF(   DATETIME_FORMAT({fldcqkpNbFjpkEYd4}, "MM") != "01",   DATETIME_FORMAT(DATEADD({fldcqkpNbFjpkEY...` |
| Previous month | multipleRecordLinks | Link to **Months** (single) |
| = Cumulative revenue | formula | Formula — Formula: `{fldkwVOnmXTdZPFfV} + {fldGWtEsXgq8SNE44}` |
| Expenses (no Personal) | rollup | Rollup — Returns: Currency |
| Revenue | rollup | Rollup — Returns: Currency |
| Appraisal Profit | formula | Formula — Formula: `{fldGWtEsXgq8SNE44} + {fldiz4LZNpeTm97kr}` |
| Appraisal Margin | formula | Formula — Formula: `IF(   {fldGWtEsXgq8SNE44},   {fld6IJvftgXP0T8l1} / {fldGWtEsXgq8SNE44} )` |
| Personal expenses | rollup | Rollup — Returns: Currency |
| # workdays | number | Number — Precision: 0 decimals |
| % workdays through month | percent | Percent |
| # days | number | Number — Precision: 0 decimals |
| Date status | singleSelect | Single select — Options: Completed, Current, Future |
| Friendly name | singleLineText | Single line text |
| First workday | date | Date |
| Last workday | date | Date |
| # months from this month | number | Number — Precision: 0 decimals |
| Days until last day | number | Number — Precision: 0 decimals |
| Days until Last workday | number | Number — Precision: 0 decimals |
| Start Date (X) | number | Number — Precision: 0 decimals |
| End Date (X) | number | Number — Precision: 0 decimals |
| % through month | percent | Percent |
| Start date (Xd) | number | Number — Precision: 0 decimals |
| End date (Xd) | number | Number — Precision: 0 decimals |
| Year (select) | singleSelect | Single select — Options: 2016, 2017, 2018, 2019, 2020, ... +16 more |
| Division months | multipleRecordLinks | Link to **Division months** |
| # division months | count | Count |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Profit | formula | Formula — Formula: `{fldGWtEsXgq8SNE44} + {fldknILTn6BzoMbtq}` |
| Expenses | rollup | Rollup — Returns: Currency |
| Margin | formula | Formula — Formula: `IF(   {fldGWtEsXgq8SNE44},   {fldkPHojEPvL392p0} / {fldGWtEsXgq8SNE44} )` |
| Category months | multipleRecordLinks | Link to **Category months** |
| Staff periods starting | multipleRecordLinks | Link to **Staff periods** |
| Staff periods ending | multipleRecordLinks | Link to **Staff periods** |
| Year | multipleRecordLinks | Link to **Years** (single) |
| = Year | formula | Formula — Formula: `IF(   VALUE(DATETIME_FORMAT({fldcqkpNbFjpkEYd4}, "YYYY")) >= 2023,   DATETIME_FORMAT({fldcqkpNbFjpkE...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   OR(     {fldvoBv10K0JfFf2x} != {fld3glipsLHkahbHI}   ),   "Yes" )` |
| Name string | multilineText | Long text |
| Cumulative revenue | currency | Currency — Symbol: $ |
| Previous month cumulative revenue | multipleLookupValues | Lookup |
| 🔖 Update cumulative figures | formula | Formula — Formula: `IF(   AND(     {flduvv6xuiz5ecVNr} = 0,     OR(       ROUNDDOWN({fld4HoNJ1f9K8zAv0}, 0) != ROUNDDOWN...` |
| Cumulative expenses | currency | Currency — Symbol: $ |
| Cumulative profit | currency | Currency — Symbol: $ |
| Previous month cumulative expenses | multipleLookupValues | Lookup |
| Previous month cumulative profit | multipleLookupValues | Lookup |
| = Cumulative expenses | formula | Formula — Formula: `{fldfCXe7xyqRU69Uh} + {fldknILTn6BzoMbtq}` |
| = Cumulative profit | formula | Formula — Formula: `{fld8SvDSMIgUCiHP9} + {fldkPHojEPvL392p0}` |
| Year earliest month start date to update cumulative figures | multipleLookupValues | Lookup |
| Is earliest month start date to update cumulative figures? | formula | Formula — Formula: `IF(   {fld1aLNLuPWrVWvlQ} = {fldcqkpNbFjpkEYd4},   "Yes" )` |
| Days comma-separated | multilineText | Long text |
| Staff cost actuals (+/-) (No W2) | rollup | Rollup — Returns: Currency |
| Transactions | multipleRecordLinks | Link to **Transactions** |
| Staff cost (No W2) test | rollup | Rollup — Returns: Currency |
| Expenses (No W2) | rollup | Rollup — Returns: Currency |
| EBITDA | formula | Formula — Formula: `{fldGWtEsXgq8SNE44} + {fld0J2D7cZBs38s2q}` |
| Toggle cumulative figures | checkbox | Checkbox |
| Customer Forecasts | multipleRecordLinks | Link to **Customer Forecasts** |
| Transactions 2 | multipleRecordLinks | Link to **Transactions** |
| K1 Share | rollup | Rollup — Returns: Currency |
| ⚙️ Cumulative figures to copy | formula | Formula — Formula: `IF(   ROUNDDOWN({fld4HoNJ1f9K8zAv0}, 0) != ROUNDDOWN({fldVjEXyUTlOgUnCP}, 0),   "Cumulative revenue,...` |
| Transactions 3 | multipleRecordLinks | Link to **Transactions** |
| Transactions 4 | multipleRecordLinks | Link to **Transactions** |
| Churned Subscriptions | multipleRecordLinks | Link to **Customer Forecasts** |
| Active Subscriptions | multipleRecordLinks | Link to **Customer Forecasts** |
| No. churned subscriptions | count | Count |
| No. active subscriptions | count | Count |
| Churn rate | formula | Formula — Formula: `IF(   AND(     {flddOsqLez77teDga} > 0,     {fldFdJRPbFI0yHNHT} < {flddOsqLez77teDga}    ),   MIN({f...` |
| # quarters from this quarter | number | Number — Precision: 0 decimals |

### Views

- **📖 All months** (grid)
- **🔖 Create division months** (grid)
- **🔖 Update cumulative figures** (grid)
- **🔨 Test (Revenue, EBITDA, Profit)** (grid)
- **🔨 Test** (grid)
- **🔨 Churn** (grid)

---

## Years

**Table ID:** `tblYbDPT13geSx0t1`

**Number of Fields:** 31

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Total Income (P&L actuals) | rollup | Rollup — Returns: Currency |
| Has data? | formula | Formula — Formula: `IF(   OR(     {fldWBZ3gF9LmQNqKs},     {fldi7UqrmPgekUmW7} > 0   ),   "Yes" )` |
| # years from this year | formula | Formula — Formula: `VALUE(DATETIME_FORMAT({fldGFVYX0ydnHTKMc}, "YYYY")) - VALUE(DATETIME_FORMAT(TODAY(), "YYYY"))` |
| Start date | formula | Formula — Formula: `DATETIME_PARSE({fld3T68QtwqeigTxf}, "YYYY")` |
| End date | formula | Formula — Formula: `DATEADD(DATEADD(DATETIME_PARSE({fld3T68QtwqeigTxf}, "YYYY"), 1, 'year'), -1, 'days')` |
| Date status | formula | Formula — Formula: `IF(     AND({fldGFVYX0ydnHTKMc}, {fldtdwn0IYfWQEnX5}),       IF(         {fldtdwn0IYfWQEnX5} < TODAY...` |
| Total Cost of Goods Sold (P&L actuals) | rollup | Rollup — Returns: Currency |
| Gross Profit (P&L actuals) | rollup | Rollup — Returns: Currency |
| Total Payroll (P&L actuals) | rollup | Rollup — Returns: Currency |
| Total Processing Fees (P&L actuals) | rollup | Rollup — Returns: Currency |
| Total Professional Fees (P&L actuals) | rollup | Rollup — Returns: Currency |
| Total Other Expenses (P&L actuals) | rollup | Rollup — Returns: Currency |
| Total Expenses (P&L actuals) | rollup | Rollup — Returns: Currency |
| Net Operating Income (P&L actuals) | rollup | Rollup — Returns: Currency |
| Net Other Income (P&L actuals) | rollup | Rollup — Returns: Currency |
| Net Income (P&L actuals) | rollup | Rollup — Returns: Currency |
| Months | multipleRecordLinks | Link to **Months** |
| Earliest month start date to update cumulative figures | rollup | Rollup — Returns: Date |
| Revenue | rollup | Rollup — Returns: Currency |
| Expenses | rollup | Rollup — Returns: Currency |
| Profit | formula | Formula — Formula: `{fldqdkygyqd9gPdCf} + {fld2kzlg3QnlmeHlo}` |
| Margin | formula | Formula — Formula: `IF(   {fldqdkygyqd9gPdCf},   {fldEnz0nXxM2sCtbN} / {fldqdkygyqd9gPdCf} )` |
| Division Years | multipleRecordLinks | Link to **Division years** |
| Category years | multipleRecordLinks | Link to **Category years** |
| Is current? | formula | Formula — Formula: `IF(   DATETIME_FORMAT(TODAY(), "YYYY") = {fld3T68QtwqeigTxf},   "Yes" )` |
| Sub-transactions | multipleRecordLinks | Link to **Sub-transactions** |
| Division months | multipleRecordLinks | Link to **Division months** |
| Category months | multipleRecordLinks | Link to **Category months** |
| Date range | formula | Formula — Formula: `"January - December" & {fld3T68QtwqeigTxf}` |
| Historical attachment | multipleAttachments | Attachment |

### Views

- **Grid view** (grid)

---

## Invoices

**Table ID:** `tblZK41RowBRBVaEE`

**Number of Fields:** 72

**Views:** 6

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | formula | Formula — Formula: `"#" & {fldi42GQ7VqfDiaYZ}` |
| Invoice number | formula | Formula — Formula: `60000 + {fldFfB3RsKEeTEhUd}` |
| Invoice date | date | Date |
| Notes | richText | Rich text |
| Total | rollup | Rollup — Returns: Number |
| Transactions | multipleRecordLinks | Link to **Transactions** (single) |
| Invoice line items | multipleRecordLinks | Link to **Invoice line items** |
| Stripe payment URL | url | URL |
| Logo URL | formula | Formula — Formula: `SUBSTITUTE({fldBCr9Bvy2GExTcx}, "_", "\\_")` |
| Logo URL (Raw) | formula | Formula — Formula: `"http://drive.google.com/uc?export=view&id=1tBs_pM5oVCfmW2PAHzVL4N0C_-esR_sP"` |
| Autonumber | autoNumber | Auto number |
| Customer | multipleRecordLinks | Link to **Customers** (single) |
| Customer street address | multipleLookupValues | Lookup |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| Division Invoice from address | multipleLookupValues | Lookup |
| Invoice from address | richText | Rich text |
| Manual due date | date | Date |
| Invoice attachment | multipleAttachments | Attachment |
| Action | singleSelect | Single select — Options: Generate invoice attachment, Request send invoice, Copy from invoice, Clear saved rates |
| Invoice title | formula | Formula — Formula: `"Invoice " & {fldi42GQ7VqfDiaYZ}` |
| Invoice line items Table_ID | formula | Formula — Formula: `"tblyjHkKFR8YqIHwn"` |
| Customer invoice address | multipleLookupValues | Lookup |
| Payment terms | singleSelect | Single select — Options: Due on receipt, Net 15, Net 30 |
| ℹ️ Due date | formula | Formula — Formula: `IF(   {fldgHzgCtueftB5qW},   {fldgHzgCtueftB5qW},   IF(     AND(       {fldcwATW3pojdxe14},       {f...` |
| ℹ️ Sent date | formula | Formula — Formula: `IF(   {fldJUgnlCo96CkU9m},   {fldJUgnlCo96CkU9m} )` |
| ℹ️ Customer | formula | Formula — Formula: `IF(   {fld0Nfz2NuvaeBlxJ},   {fld0Nfz2NuvaeBlxJ} )` |
| ℹ️ Total | formula | Formula — Formula: `{fldGUilCx8GG5nnSV}` |
| Last generated invoice | lastModifiedTime | Last modified time |
| ℹ️ Customer invoice address | richText | Rich text |
| 🔖 Copy fields? | formula | Formula — Formula: `IF(   OR(     REGEX_REPLACE({fldobcVI3KWwZGRWv} & "", "[,\\s]+", "") != REGEX_REPLACE({fld5pe8DHQafi...` |
| Customer email address | multipleLookupValues | Lookup |
| Sent invoice | checkbox | Checkbox |
| Date sent | lastModifiedTime | Last modified time |
| Send feedback status | singleSelect | Single select — Options: Missing customer or email address, Missing invoice attachment, Missing due date, Successfully sent invoice, Creating new Stripe customer and auto-retrying… |
| Customers | multipleRecordLinks | Link to **Customers** |
| Invoice record ID | formula | Formula — Formula: `RECORD_ID()` |
| Autogenerated | checkbox | Checkbox |
| Division record ID | rollup | Rollup — Returns: Single line text |
| Customer autosends recurring invoices? | multipleLookupValues | Lookup |
| Invoice paid | date | Date |
| Date invoice paid | lastModifiedTime | Last modified time |
| Days since sent | formula | Formula — Formula: `IF(   {fld8RGuyg4O1ZpGks},   DATETIME_DIFF(TODAY(), {fld8RGuyg4O1ZpGks}, 'days') )` |
| Days overdue | formula | Formula — Formula: `IF(   AND(     {fld8RGuyg4O1ZpGks},     {fldSvDUNwDXRcUcvt} < TODAY()       ),   DATETIME_DIFF({fldS...` |
| Invoice status | singleSelect | Single select — Options: None, Generated, Sent, Paid |
| Payment method | multipleLookupValues | Lookup |
| Trigger | singleSelect | Single select — Options: Send invoice via email |
| Test invoice button | button | Button |
| Stripe Customer ID (from Customer) | multipleLookupValues | Lookup |
| Stripe Invoice ID | singleLineText | Single line text |
| Created date | createdTime | Created time |
| # payment term days | formula | Formula — Formula: `SWITCH(   {fldcwATW3pojdxe14},   "Due on receipt", 0,   "Net 15", 14,   "Net 30", 29 )` |
| ℹ️ Due date (string) | formula | Formula — Formula: `IF(   {fldSvDUNwDXRcUcvt},   DATETIME_FORMAT({fldSvDUNwDXRcUcvt}, "MM/DD/YYYY") )` |
| ℹ️ Total (string) | formula | Formula — Formula: `IF( LEFT({fldGUilCx8GG5nnSV}&"",1,1)='-', '-', '')&'$'& IF( ABS(VALUE({fldGUilCx8GG5nnSV}&""))>=1000...` |
| Total transaction amounts | rollup | Rollup — Returns: Currency |
| Mark invoice as paid? | formula | Formula — Formula: `IF(   AND(     {fldDI6wcHAXGudkYs} > 0,     {fldDI6wcHAXGudkYs} >= {fldIpkEFICaf9Bgc8}   ),   "Yes" ...` |
| # days until due | formula | Formula — Formula: `IF(   {fldSvDUNwDXRcUcvt},   MAX(     0,     DATETIME_DIFF({fldSvDUNwDXRcUcvt}, TODAY(), 'days')   )...` |
| Customer invoice cc email addresses | multipleLookupValues | Lookup |
| Edit customer URL | multipleLookupValues | Lookup |
| 🚦 Customer email address validation | formula | Formula — Formula: `IF(   {fldq4NYw7N8BQLbBi} = "",   "🔴 Missing customer email address",   IF(     FIND(",", {fldq4NYw7...` |
| Customer email address string | rollup | Rollup — Returns: Single line text |
| [Edit customer] | button | Button |
| Created by | createdBy | Created by |
| Customer record ID | rollup | Rollup — Returns: Single line text |
| Customer name | rollup | Rollup — Returns: Single line text |
| Copy from invoice | multipleRecordLinks | Link to **Invoices** (single) |
| Copied from invoice | checkbox | Checkbox |
| Copy feedback status | singleSelect | Single select — Options: Copying…, Done copying, Missing an invoice to copy from |
| Copy from invoice record ID | rollup | Rollup — Returns: Single line text |
| # line items | count | Count |
| Stripe marked as paid | checkbox | Checkbox |
| Service type | multipleLookupValues | Lookup |
| Deals | multipleRecordLinks | Link to **Deals** |

### Views

- **📖 All invoices** (grid)
- **🔖 Copy fields** (grid)
- **👀 Fields to copy** (grid)
- **🔨 Test** (grid)
- **Grid 5** (grid)
- **➡️ Sync out** (grid)

---

## Invoice line items

**Table ID:** `tblyjHkKFR8YqIHwn`

**Number of Fields:** 24

**Views:** 4

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | autoNumber | Auto number |
| Invoice | multipleRecordLinks | Link to **Invoices** (single) |
| Description | richText | Rich text |
| Quantity | number | Number — Precision: 0 decimals |
| ✏️ Rate (manual) | number | Number — Precision: 2 decimals |
| Amount | formula | Formula — Formula: `{fld8FUtwWaJ60O7jq} * MAX({fldcASPiMZhOPDGJH}, 1)` |
| Product or service | multipleRecordLinks | Link to **Products and services** (single) |
| Date | date | Date |
| ℹ️ Activity | formula | Formula — Formula: `IF(   {fldHIpyPp0nJNRyjG},   {fldHIpyPp0nJNRyjG} )` |
| ℹ️ Date | formula | Formula — Formula: `IF(   {fldPjlPfT3odStD0B},   {fldPjlPfT3odStD0B} )` |
| ℹ️ Description | formula | Formula — Formula: `IF(   {flds8ZlIK9ePm2se6},   {flds8ZlIK9ePm2se6} )` |
| ℹ️ Quantity | formula | Formula — Formula: `IF(   {fldX17S9iNa2kxxzt},   {fldX17S9iNa2kxxzt},   1 )` |
| ℹ️ Rate | formula | Formula — Formula: `IF(   {fldN2Uc6k49F93Xyp},   {fldN2Uc6k49F93Xyp},   IF(     {fld8Qehlca6qZMGnB},     {fld8Qehlca6qZM...` |
| ℹ️ Amount | formula | Formula — Formula: `IF(   {fldMZqxK15vLb7fbq},   {fldMZqxK15vLb7fbq},   0 )` |
| 🔍 Cost per unit | multipleLookupValues | Lookup |
| Invoice record ID | rollup | Rollup — Returns: Single line text |
| Amount (saved) | number | Number — Precision: 2 decimals |
| Rate (saved) | number | Number — Precision: 2 decimals |
| Product and service record ID | rollup | Rollup — Returns: Single line text |
| Stripe Invoice Item ID | singleLineText | Single line text |
| Created date | createdTime | Created time |
| Invoice Action | multipleLookupValues | Lookup |
| # products or services | count | Count |
| Service type (Product or service) | multipleLookupValues | Lookup |

### Views

- **📖 All invoice line items** (grid)
- **👀 Fields to copy** (grid)
- **🔨 Test** (grid)
- **🔖 Delete** (grid)

---

## Products and services

**Table ID:** `tbl1xydb8qhgxSqna`

**Number of Fields:** 5

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Cost per unit | number | Number — Precision: 2 decimals |
| Product and service record ID | formula | Formula — Formula: `RECORD_ID()` |
| Invoice line items | multipleRecordLinks | Link to **Invoice line items** |
| Service type | singleSelect | Single select — Options: Retainer, Contract |

### Views

- **Grid view** (grid)

---

## Content Calendar

**Table ID:** `tblfwqNcBbkQCfGZ0`

**Number of Fields:** 24

**Views:** 4

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Planned Topic | singleLineText | Single line text |
| Task Type | singleSelect | Single select — Options: Creative Production, Posting, Both, Other |
| Brand | singleSelect | Single select — Options: Bright Vessel, Bright Plugins, Bright Hosting |
| Weekday | singleSelect | Single select — Options: Monday, Tuesday, Wednesday, Thursday, Friday, ... +2 more |
| Post Platform | singleSelect | Single select — Options: Facebook, Instagram, LinkedIn Jackson, LinkedIn Business, Tiktok, ... +1 more |
| Due Date | dateTime | Date & Time |
| Category | singleSelect | Single select — Options: Case Study, Educational, Product Update, Thought Leadership, Newsletter Recap, ... +2 more |
| Content Type | singleSelect | Single select — Options: Blog Post, Video, Newsletter, Carousel, Case Study, ... +1 more |
| Notes | multilineText | Long text |
| Attachments | multipleAttachments | Attachment |
| Assigned To | multipleRecordLinks | Link to **Staff** (single) |
| Status | singleSelect | Single select — Options: Drafting, Needs Review, Scheduled, Sent, Published |
| Link to Asset | url | URL |
| Freedcamp Task URL | url | URL |
| Planable Post URL | url | URL |
| Sync ID | formula | Formula — Formula: `RECORD_ID()` |
| Assigned To Email | multipleLookupValues | Lookup |
| Asset Status | singleSelect | Single select — Options: Not Started, In Progress, Delivered, Approved |
| Last Modified | lastModifiedTime | Last modified time |
| Podawaa Boosted | checkbox | Checkbox |
| Podawaa Like Count | multipleSelects | Multiple select — Options: 20, 50, 100, 250 |
| LinkedIn Boosted | checkbox | Checkbox |
| Podawaa Like Count copy | multipleSelects | Multiple select — Options: Slow, Standard, Super Fast |
| Division | multipleRecordLinks | Link to **Divisions** (single) |

### Views

- **Grid view** (grid)
- **Status Filtered ** (grid)
- **Creative Production** (grid)
- **Posting** (grid)

---

## Import transactions

**Table ID:** `tblLJznh5PMDU1ymw`

**Number of Fields:** 7

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Division | multipleRecordLinks | Link to **Divisions** (single) |
| Amount | currency | Currency — Symbol: $ |
| Available date | date | Date |
| Customer email | email | Email |
| Customer name | singleLineText | Single line text |
| Transaction | multipleRecordLinks | Link to **Transactions** |

### Views

- **Grid view** (grid)
- **🔖 Import to Transactions ** (grid)
- **🔨 Test** (grid)

---

## Bright Plugins Orders

**Table ID:** `tbl5v3ZYmrwqkGbmM`

**Number of Fields:** 14

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 First Name | singleLineText | Single line text |
| Last Name | singleLineText | Single line text |
| Email | singleLineText | Single line text |
| Product Name | singleLineText | Single line text |
| _stripe_customer_id | singleLineText | Single line text |
| _stripe_source_id | singleLineText | Single line text |
| transaction_id | singleLineText | Single line text |
| customer_ip_address | singleLineText | Single line text |
| discount_total | singleLineText | Single line text |
| total | singleLineText | Single line text |
| date_paid | singleLineText | Single line text |
| code | singleLineText | Single line text |
| discount | singleLineText | Single line text |
| Notes | multilineText | Long text |

### Views

- **📖 All bright plugins orders** (grid)
- **🔨 Test** (grid)

---

## QB Customer Export

**Table ID:** `tbl69BCAInidnPWMp`

**Number of Fields:** 8

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Fields Name | singleLineText | Single line text |
| Fields Zip | singleLineText | Single line text |
| Fields City | singleLineText | Single line text |
| Fields Street address | singleLineText | Single line text |
| Fields Email | singleLineText | Single line text |
| Fields Phone | singleLineText | Single line text |
| Fields Country | singleLineText | Single line text |
| Fields Company name | singleLineText | Single line text |

### Views

- **📖 All customers** (grid)
- **🔨 Test** (grid)

---

## QB Customer Transactions Back Up

**Table ID:** `tblPHOZBhipTGJlKB`

**Number of Fields:** 9

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Transaction Number | singleLineText | Single line text |
| Dates | date | Date |
| Customer | singleSelect | Single select — Options: United Site Services, Inc., Golden Eagle, Old Country Design, IMC DI / RepZio, Dave Skodny, ... +107 more |
| Product/Service | singleSelect | Single select — Options: Management Services:Customized Management, Web Development:WooCommerce Development, Web Development:Custom Web Development, Woo Development, Management Services:WooCommerce Start-Up Subscription, ... +14 more |
| Memo / Description | richText | Rich text |
| Quantity | number | Number — Precision: 2 decimals |
| Price | currency | Currency — Symbol: $ |
| Amount | formula | Formula — Formula: `{fldbvjvNoq3vWRrFW}*({fldeOWNsXFZv7UPyE})` |
| Created date | createdTime | Created time |

### Views

- **All Transactions** (grid)
- **By Customer** (grid)
- **By Customer / Product - Service** (grid)

---

## Freedcamp projects

**Table ID:** `tblcfrUyRkleUnn4r`

**Number of Fields:** 6

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Project name | singleLineText | Single line text |
| Project ID | singleLineText | Single line text |
| Group ID | singleLineText | Single line text |
| Group name | singleLineText | Single line text |
| Project description | multilineText | Long text |

### Views

- **Grid view** (grid)

---

## Key Assets

**Table ID:** `tbliw9j0gua7bSsqv`

**Number of Fields:** 4

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Assignee | url | URL |
| Notes | multilineText | Long text |
| Status | singleSelect | Single select — Options: Todo, In progress, Done |

### Views

- **Grid view** (grid)

---

## Deals

**Table ID:** `tblVlfWmK8JQNE6fB`

**Number of Fields:** 32

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Deal Name | singleLineText | Single line text |
| Customers | multipleRecordLinks | Link to **Customers** |
| Name (from Customers) | multipleLookupValues | Lookup |
| First Name (from Customers) | multipleLookupValues | Lookup |
| Last Name (from Customers) | multipleLookupValues | Lookup |
| Company name (from Customers) | multipleLookupValues | Lookup |
| Stage | singleSelect | Single select — Options: Prospect, Qualified, Proposal Sent, Negotiation, Closed Won, ... +2 more |
| Forecast Value | currency | Currency — Symbol: $ |
| Final Value | formula | Formula — Formula: `IF({fldYArsIR8oXqRUZz} = "Closed Won", {fldIy46LBH001lAnB})` |
| Expected Close Date | date | Date |
| Deal Source | singleSelect | Single select — Options: WooCommerce, WordPress, Call Lead, LinkedIn, Facebook, ... +3 more |
| Notes | multilineText | Long text |
| Invoices | multipleRecordLinks | Link to **Invoices** |
| Total (from Invoices) | multipleLookupValues | Lookup |
| Total Deal Value | rollup | Rollup — Returns: Number |
| Sales Rep | multipleRecordLinks | Link to **Staff** |
| Name (from Sales Rep) | multipleLookupValues | Lookup |
| Email (from Sales Rep) | multipleLookupValues | Lookup |
| Title (from Sales Rep) | multipleLookupValues | Lookup |
| Resource (from Sales Rep) | multipleLookupValues | Lookup |
| Transactions (from Sales Rep) | multipleLookupValues | Lookup |
| Status | formula | Formula — Formula: `IF({fldYArsIR8oXqRUZz} = "Closed Won", "✅ Won", IF({fldYArsIR8oXqRUZz} = "Closed Lost", "❌ Lost", "⏳...` |
| Last Stage Update | lastModifiedTime | Last modified time |
| Days in Stage | formula | Formula — Formula: `DATETIME_DIFF(TODAY(), {fldmAGNOcy2SjsXNj}, 'days')` |
| First Name | singleLineText | Single line text |
| Last Name | singleLineText | Single line text |
| Company Name | singleLineText | Single line text |
| Email | email | Email |
| Phone Text | singleLineText | Single line text |
| Title | singleLineText | Single line text |
| Customer Created ✅ | checkbox | Checkbox |
| Last Modified Time | lastModifiedTime | Last modified time |

### Views

- **➡️ Sync out permanently** (grid)

---

## Import woocommerce subscriptions

**Table ID:** `tblhIS39XLZhMj54N`

**Number of Fields:** 21

**Views:** 6

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Woocommerce subscription status | singleLineText | Single line text |
| Woocommerce next payment date | date | Date |
| Woocommerce subscription ID | singleLineText | Single line text |
| Woocommerce customer ID | singleLineText | Single line text |
| Customer Forecast | multipleRecordLinks | Link to **Customer Forecasts** (single) |
| Attempted to match to customer forecast | checkbox | Checkbox |
| Woocommerce billing period | singleLineText | Single line text |
| Woocommerce full name | singleLineText | Single line text |
| Woocommerce billing first name | singleLineText | Single line text |
| Woocommerce billing last name | singleLineText | Single line text |
| Woocommerce billing email | email | Email |
| Woocommerce billing company | singleLineText | Single line text |
| Woocommerce billing address | multilineText | Long text |
| Woocommerce cancelled date | date | Date |
| Forecast amount | currency | Currency — Symbol: $ |
| Woocommerce start date | date | Date |
| Woocommerce end date | date | Date |
| Created new forecast | checkbox | Checkbox |
| No. customer forecasts | count | Count |
| Has duplicates? | formula | Formula — Formula: `IF(   {fldSWhVMFNh7PADV4} > 1,   "Yes" )` |

### Views

- **Grid view** (grid)
- **🔖 Find customer forecast** (grid)
- **🔖 Create customer forecast** (grid)
- **🟢 Found one** (grid)
- **🟢 Found multiple** (grid)
- **⭐️ Created one** (grid)

---

## Subscription products

**Table ID:** `tblzYndsEp4Jckvsz`

**Number of Fields:** 2

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Customer Forecasts | multipleRecordLinks | Link to **Customer Forecasts** |

### Views

- **Grid view** (grid)

---

## Timezones

**Table ID:** `tblkgQ0eCyIm4tfhk`

**Number of Fields:** 8

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Timezone name | singleLineText | Single line text |
| Staff | multipleRecordLinks | Link to **Staff** |
| Region | singleSelect | Single select — Options: Africa, America, Antarctica, Asia, Atlantic, ... +4 more |
| # hours from GMT/UTC | number | Number — Precision: 0 decimals |
| GMT +- | multilineText | Long text |
| UTC +- | multilineText | Long text |
| NOW() in timezone | dateTime | Date & Time |
| Local YYYY-MM-DD | singleLineText | Single line text |

### Views

- **Grid view** (grid)

---

## SDR Calls

**Table ID:** `tblCBL5ZRyEBb7mzF`

**Number of Fields:** 26

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Call Record Name | singleLineText | Single line text |
| Call Date | dateTime | Date & Time |
| SDR Rep | multipleRecordLinks | Link to **Staff** (single) |
| First Name | singleLineText | Single line text |
| Last Name | singleLineText | Single line text |
| Title | singleLineText | Single line text |
| Company | singleLineText | Single line text |
| Email | email | Email |
| Domain | singleLineText | Single line text |
| LinkedIn URL | url | URL |
| Direct Phone | singleLineText | Single line text |
| Company Phone | singleLineText | Single line text |
| Mobile Phone | singleLineText | Single line text |
| Industry | singleLineText | Single line text |
| Call Duration | singleLineText | Single line text |
| Call Direction | singleSelect | Single select — Options: Outbound, Inbound |
| Dial Session Type | singleLineText | Single line text |
| To Number | singleLineText | Single line text |
| From Number | singleLineText | Single line text |
| Result | singleSelect | Single select — Options: Did Not Answer, Leave No Message / Email - Heather Hanna, Prospect Hang Up, Bad Data / Bad Number, Potential Meeting / A.F.I. - Heather Hanna, ... +6 more |
| Voicemail Name | singleLineText | Single line text |
| Call Notes | multilineText | Long text |
| List Name | singleLineText | Single line text |
| Tag | singleLineText | Single line text |
| Contact | multipleRecordLinks | Link to **SDR Contacts** (single) |
| Company Record | multipleRecordLinks | Link to **SDR Companies** (single) |

### Views

- **Grid view** (grid)

---

## SDR Contacts

**Table ID:** `tblwkqCuTvL5S8q03`

**Number of Fields:** 18

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Contact Name | singleLineText | Single line text |
| First Name | singleLineText | Single line text |
| Last Name | singleLineText | Single line text |
| Company | multipleRecordLinks | Link to **SDR Companies** (single) |
| Title | singleLineText | Single line text |
| Email | email | Email |
| Domain | singleLineText | Single line text |
| LinkedIn URL | url | URL |
| Direct Phone | singleLineText | Single line text |
| Company Phone | singleLineText | Single line text |
| Mobile Phone | singleLineText | Single line text |
| Industry | singleLineText | Single line text |
| Last Contacted Date | dateTime | Date & Time |
| Last Result | singleLineText | Single line text |
| Contact Source List | singleLineText | Single line text |
| Notes | multilineText | Long text |
| Active | checkbox | Checkbox |
| SDR Calls | multipleRecordLinks | Link to **SDR Calls** |

### Views

- **Grid view** (grid)

---

## SDR Companies

**Table ID:** `tblZlGNtX0Sgnvm7g`

**Number of Fields:** 10

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Company Name | singleLineText | Single line text |
| Domain | singleLineText | Single line text |
| Industry | singleLineText | Single line text |
| Company Phone | singleLineText | Single line text |
| Website | url | URL |
| LinkedIn Page | url | URL |
| SDR Contacts | multipleRecordLinks | Link to **SDR Contacts** |
| Location | singleLineText | Single line text |
| Notes | multilineText | Long text |
| SDR Calls | multipleRecordLinks | Link to **SDR Calls** |

### Views

- **Grid view** (grid)

---
