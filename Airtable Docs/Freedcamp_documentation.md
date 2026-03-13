# Freedcamp — Airtable Base Documentation

This document describes the schema for the **Freedcamp** Airtable base.

**Total Tables:** 8

## Table of Contents

1. [Freedcamp projects](#freedcamp-projects)
2. [Freedcamp groups](#freedcamp-groups)
3. [Freedcamp timetracking](#freedcamp-timetracking)
4. [Freedcamp users](#freedcamp-users)
5. [Staff](#staff)
6. [Staff periods](#staff-periods)
7. [Months](#months)
8. [Timezones](#timezones)

---

## Freedcamp projects

**Table ID:** `tblqULMO99wslrsHK`

**Number of Fields:** 38

**Views:** 7

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | formula | Formula — Formula: `{fldIGl50qQeKC5cZi}` |
| Group ID | singleLineText | Single line text |
| Group name | singleLineText | Single line text |
| ℹ️ Group name | formula | Formula — Formula: `{fldmBgSf4RIoNnNiw}` |
| Freedcamp group | multipleRecordLinks | Link to **Freedcamp groups** (single) |
| Last refreshed timelogs | dateTime | Date & Time |
| Last refreshed timelogs before today? | formula | Formula — Formula: `IF(   OR(     {fldqmjuZDOzO1YMXq} = "",     IS_BEFORE({fldqmjuZDOzO1YMXq}, TODAY())   ),   "Yes" )` |
| Most recent timetracking | rollup | Rollup — Returns: Date |
| Days since last timetracking | formula | Formula — Formula: `IF(   {fldKJLPENSXEdyeQr},   WORKDAY_DIFF({fldKJLPENSXEdyeQr}, TODAY()) )` |
| Days since last modified project status | formula | Formula — Formula: `IF(   {fldCzKdI91IuiUXoa},   WORKDAY_DIFF({fldCzKdI91IuiUXoa}, TODAY()) )` |
| 🔖 Refresh timelogs | formula | Formula — Formula: `"Yes"` |
| Project status | singleSelect | Single select — Options: Open, Closed |
| = Project status | formula | Formula — Formula: `IF(   AND(     {fld8KT5gzhWdICx2r} != "Closed",     {fldePbCS1lM5T0HkV} >= 30,     {fldUytwCqo4HPK1U...` |
| ⚙️ Fields to copy | formula | Formula — Formula: ` IF(   {fldQudM2kgKc6RmZ0} != {fldmBgSf4RIoNnNiw},   "Group" )` |
| Project name | singleLineText | Single line text |
| Project ID | singleLineText | Single line text |
| Project description | multilineText | Long text |
| Action | singleSelect | Single select — Options: Get all timelogs, Refresh recent timelogs |
| Imported initial timetracking | checkbox | Checkbox |
| Freedcamp timetracking | multipleRecordLinks | Link to **Freedcamp timetracking** |
| No. timelogs | count | Count |
| Last modified action | lastModifiedTime | Last modified time |
| Created | createdTime | Created time |
| Total budgeted hours | number | Number — Precision: 0 decimals |
| Total tracked hours | rollup | Rollup — Returns: Number |
| % of total budget used | formula | Formula — Formula: `IF(   {fld5sYn84L6YaYZq7} > 0,   {flduY6hcVo8zluirv} / {fld5sYn84L6YaYZq7} )` |
| Record ID | formula | Formula — Formula: `RECORD_ID()` |
| Toggle copy fields | checkbox | Checkbox |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fldzA0HHdPuPa5Dp3} = 0,{fld7df0SHZgHv342Y}),"Yes")` |
| Last modified project status | lastModifiedTime | Last modified time |
| Budget type | singleSelect | Single select — Options: Fixed budget, Monthly budget |
| Freedcamp timetracking IDs | multipleLookupValues | Lookup |
| Freedcamp record IDs | multipleLookupValues | Lookup |
| Record ID (PM) | singleLineText | Single line text |
| Timetracking JSON | rollup | Rollup — Returns: Single line text |
| Total timelogs count | count | Count |
| Total timelogs in last 60 days | count | Count |
| Total timelogs count copy | count | Count |

### Views

- **Grid view** (grid)
- **🔖 Refresh timelogs** (grid)
- **🔖 Copy fields** (grid)
- **🔨 Test** (grid)
- **Needs initial timetracking** (grid)
- **Has initial timetracking** (grid)
- **➡️ Sync to Master projects** (grid)

---

## Freedcamp groups

**Table ID:** `tblH1naxOF2MoCLcg`

**Number of Fields:** 3

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Freedcamp projects | multipleRecordLinks | Link to **Freedcamp projects** |
| Group ID | multipleLookupValues | Lookup |

### Views

- **Grid view** (grid)

---

## Freedcamp timetracking

**Table ID:** `tblJUWkgrb4wWKPuS`

**Number of Fields:** 60

**Views:** 11

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Group name | multipleLookupValues | Lookup |
| Project name | multipleLookupValues | Lookup |
| Freedcamp project | multipleRecordLinks | Link to **Freedcamp projects** (single) |
| Project ID | singleLineText | Single line text |
| Staff | multipleLookupValues | Lookup |
| Freedcamp user | multipleRecordLinks | Link to **Freedcamp users** (single) |
| First name | multipleLookupValues | Lookup |
| Hours | formula | Formula — Formula: `{fldIwyCeFcQ3PPbq4} / 60` |
| Description | multilineText | Long text |
| Date | number | Number — Precision: 0 decimals |
| 🗓 Date | formula | Formula — Formula: `DATETIME_PARSE({fldqRzH3eY04W42A9}, "X")` |
| Start time (GMT) | formula | Formula — Formula: `IF(   {fldfh3fBP7s6sq7Yx},   DATETIME_PARSE({fldfh3fBP7s6sq7Yx}, "X") ) ` |
| Start time (Local) | formula | Formula — Formula: `IF(   {fldNoOkSZ5bCpAvtf},   DATETIME_PARSE(     DATETIME_FORMAT(       SET_TIMEZONE(         {fldNo...` |
| Start time (Local YYYY-MM-DD) | formula | Formula — Formula: `IF(   {fldxY9PqcPLcSGm1C},   DATETIME_FORMAT(SET_TIMEZONE({fldxY9PqcPLcSGm1C}, {fldQKNCtG4ixJKAJS}),...` |
| Last modified time | lastModifiedTime | Last modified time |
| Modified minutes ago | formula | Formula — Formula: `IF(   AND(     {fldbCjXC8eqTLqeUO},     {fldNoOkSZ5bCpAvtf}   ),   DATETIME_DIFF({fldbCjXC8eqTLqeUO}...` |
| Timezone | multipleLookupValues | Lookup |
| Created by ID | singleLineText | Single line text |
| Assigned to ID | singleLineText | Single line text |
| Task ID (link_item_id) | singleLineText | Single line text |
| Minutes count | number | Number — Precision: 2 decimals |
| Local YYYY-MM-DD | multipleLookupValues | Lookup |
| Local time | multipleLookupValues | Lookup |
| Timelog is staff's local today? | formula | Formula — Formula: `IF(   AND(     {fldRnv188RqH5uYIl},     {fldRnv188RqH5uYIl} = {fldnZZ2wa2jtUCL8L}   ),   "Yes" )` |
| created_ts | singleLineText | Single line text |
| Created date | createdTime | Created time |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fldffXH7WzN8j6LeS} = 0,{fldodE8GnNHDXnIQv}),"Yes")` |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fld1aNx69p6YTnvEc} != {fldQI6fhfJTRIjJ3e},"Freedcamp user, ") & IF({fldhjzNAqNpdKXxTD} != {fldTN...` |
| Toggle copy fields | checkbox | Checkbox |
| = Freedcamp user | formula | Formula — Formula: `IF(   {fld1aNx69p6YTnvEc},   {fld1aNx69p6YTnvEc},   IF(     {fldsKt4FEbXAa3PyD},     {fldsKt4FEbXAa3...` |
| = Freedcamp project | formula | Formula — Formula: `IF(   {fldhjzNAqNpdKXxTD},   {fldhjzNAqNpdKXxTD},   IF(     {fldOyNEpKW6QWG44h},     {fldOyNEpKW6QWG...` |
| Month | formula | Formula — Formula: `IF(   {fldsuuFcz0Sj3a88D},   DATETIME_FORMAT({fldsuuFcz0Sj3a88D}, "YYYY-MM MMMM") )` |
| Full name | multipleLookupValues | Lookup |
| [Task URL] | formula | Formula — Formula: `"https://support.brightvessel.com/view/" & {fldOyNEpKW6QWG44h} & "/tasks/panel/task/" & {fldcK7PrcDP...` |
| Open task | button | Button |
| Staff record ID (PM) | rollup | Rollup — Returns: Single line text |
| Monday that week | formula | Formula — Formula: `IF(   {fldsuuFcz0Sj3a88D},   DATEADD({fldsuuFcz0Sj3a88D}, -MOD(WEEKDAY({fldsuuFcz0Sj3a88D}) - 1, 7),...` |
| = Week | formula | Formula — Formula: `IF(   {fld0RHYSk38DC5RTw},   IF(     AND(       DATETIME_FORMAT({fld0RHYSk38DC5RTw}, "WW") < 26,    ...` |
| = Staff week (PM) | formula | Formula — Formula: `IF(   AND(     {fldlaANYw9zN3UZNx},      {fldBq9g2UW9PvCunj}   ),   "👤" & {fldlaANYw9zN3UZNx} & "👤 /...` |
| Start time (GMT YYYY-MM-DD) | formula | Formula — Formula: `IF(   {fldfh3fBP7s6sq7Yx},   DATETIME_FORMAT(DATETIME_PARSE({fldfh3fBP7s6sq7Yx}, "X"), "YYYY-MM-DD")...` |
| Start time (Local string) | formula | Formula — Formula: `IF(   {fldxY9PqcPLcSGm1C},   IF(   {fldNoOkSZ5bCpAvtf},     DATETIME_FORMAT(       SET_TIMEZONE(    ...` |
| Project record ID | rollup | Rollup — Returns: Single line text |
| = Project week (PM) | formula | Formula — Formula: `IF(   AND(     {fldwJGiEZqEGJDp7n},      {fldBq9g2UW9PvCunj}   ),   "🚀" & {fldwJGiEZqEGJDp7n} & "🚀 /...` |
| = Project staff month (PM) | formula | Formula — Formula: `IF(   AND(     {fldwJGiEZqEGJDp7n},      {fldlaANYw9zN3UZNx},      {fldcitvTmeAgwu6DS}   ),   "🚀" & ...` |
| = Month | formula | Formula — Formula: `IF(   {fldsuuFcz0Sj3a88D},   DATETIME_FORMAT({fldsuuFcz0Sj3a88D}, "YY-MM MMM") )` |
| = Project month (PM) | formula | Formula — Formula: `IF(   AND(     {fldwJGiEZqEGJDp7n},      {fldcitvTmeAgwu6DS}   ),   "🚀" & {fldwJGiEZqEGJDp7n} & "🚀" ...` |
| = Staff month (PM) | formula | Formula — Formula: `IF(   AND(     {fldlaANYw9zN3UZNx},      {fldcitvTmeAgwu6DS}   ),   "👤" & {fldlaANYw9zN3UZNx} & "👤" ...` |
| Staff month != Staff month | formula | Formula — Formula: `IF(   {column_value_fldrUudbRBKkoKCbw} != {flds3XxAGgMBsyyr9},   "Yes" )` |
| Record ID | formula | Formula — Formula: `RECORD_ID()` |
| Deleted in Freedcamp | checkbox | Checkbox |
| [Time URL] | formula | Formula — Formula: `"https://support.brightvessel.com/view/" & {fldOyNEpKW6QWG44h} & "/time/" & {fldajMtDLPSHm38wC}` |
| Project record ID (PM) | rollup | Rollup — Returns: Single line text |
| JSON Lookup for Payload | formula | Formula — Formula: `'{ "id": "'  & {fldajMtDLPSHm38wC} & '", "recordId": "'  & RECORD_ID() & '", "date": "'  & {fldsuuFc...` |
| = Project (PM) | formula | Formula — Formula: `{fldwJGiEZqEGJDp7n}` |
| = Staff (PM) | formula | Formula — Formula: `{fldlaANYw9zN3UZNx}` |
| Logged time (Duration) | formula | Formula — Formula: `{fldlitMKDdo9ze6Ug} * 3600` |
| ℹ️ Project name | formula | Formula — Formula: `{fldqxcx6X7tq6uNWa}` |
| Created time (GMT) | formula | Formula — Formula: `IF(   {fldfh3fBP7s6sq7Yx},   DATETIME_PARSE({fldfh3fBP7s6sq7Yx}, "X") ) ` |
| Created day (YYYY-MM-DD) | formula | Formula — Formula: `DATETIME_FORMAT({fldNuaZKbjLXPkCVj}, "YYYY-MM-DD")` |

### Views

- **➡️ Field order** (grid)
- **📁 Grouped by created day** (grid)
- **🔍 Endeavor** (grid)
- **🔍 USS** (grid)
- **🔖 Link to Project** (grid)
- **🔖 Copy fields** (grid)
- **✅ Toggled** (grid)
- **➡️ Sync to PM** (grid)
- **Grid view** (grid)
- **Test** (grid)
- **Test sync discrep** (grid)

---

## Freedcamp users

**Table ID:** `tbl1GGBhDo2knwEMa`

**Number of Fields:** 18

**Views:** 4

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Full name | singleLineText | Single line text |
| First name | singleLineText | Single line text |
| Last name | singleLineText | Single line text |
| Email address | email | Email |
| Total hours timetracked today | rollup | Rollup — Returns: Number |
| Last synced timelog | multipleLookupValues | Lookup |
| Latest modified timelog | multipleLookupValues | Lookup |
| Latest modified timelog minutes ago | multipleLookupValues | Lookup |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Local YYYY-MM-DD | multipleLookupValues | Lookup |
| Timezone | multipleLookupValues | Lookup |
| Local time | multipleLookupValues | Lookup |
| Staff record ID (PM) | rollup | Rollup — Returns: Single line text |
| Avatar | multipleAttachments | Attachment |
| Freedcamp timetracking | multipleRecordLinks | Link to **Freedcamp timetracking** |
| Matched to Staff | checkbox | Checkbox |
| Email address (sanitised) | formula | Formula — Formula: `LOWER(REGEX_REPLACE(TRIM({fld4xU9EJ0aui9aM8}), "[^a-zA-Z0-9@._%+-]", ""))` |

### Views

- **Grid view** (grid)
- **🔨 Test** (grid)
- **🔖 Match to Staff** (grid)
- **🔴 No matching Staff** (grid)

---

## Staff

**Table ID:** `tblkoimVFR9sPNcJ0`

**Number of Fields:** 47

**Views:** 6

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Staff periods | multipleRecordLinks | Link to **Staff periods** |
| Earliest cost period start | date | Date |
| Latest cost period end | date | Date |
| Freedcamp user | multipleRecordLinks | Link to **Freedcamp users** (single) |
| Latest modified timelog minutes ago | multipleLookupValues | Lookup |
| Latest modified timelog | multipleLookupValues | Lookup |
| First name (from Freedcamp user) | multipleLookupValues | Lookup |
| Staff record ID (PM) | formula | Formula — Formula: `RECORD_ID()` |
| Staff weeks | singleLineText | Single line text |
| Email | email | Email |
| Send timetracking reports & reminders | checkbox | Checkbox |
| Is between 4pm – 8pm local time? | formula | Formula — Formula: `IF(   {fldhYed54ez8muj8y},   IF(     AND(       VALUE(DATETIME_FORMAT({fldhYed54ez8muj8y}, 'HH')) >=...` |
| 🔖 Send daily timetracking reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         {fldIVlHrXTRZukFaT} = "Weekday",         "/* Friday sends a sp...` |
| Last sent timetracking reminder | dateTime | Date & Time |
| Test candidate timetracking reminder | checkbox | Checkbox |
| Test candidate end of month reminder | checkbox | Checkbox |
| Logo URL (Sub) | formula | Formula — Formula: `SUBSTITUTE("http://drive.google.com/uc?export=view&id=1tBs_pM5oVCfmW2PAHzVL4N0C_-esR_sP", "_", "\\_"...` |
| Logo URL (Raw) | formula | Formula — Formula: `"http://drive.google.com/uc?export=view&id=1tBs_pM5oVCfmW2PAHzVL4N0C_-esR_sP"` |
| 🔖 Send Friday timetracking reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         "/* Day and time */",         {fldaMOrlWE6k9JoeM} = "Friday", ...` |
| Total hours timetracked today | rollup | Rollup — Returns: Number |
| Last synced timelog | multipleLookupValues | Lookup |
| Project staff months | singleLineText | Single line text |
| Avatar | multipleLookupValues | Lookup |
| Test candidate friday timetracking reminder | checkbox | Checkbox |
| Last send Friday reminder | date | Date |
| Staff months | singleLineText | Single line text |
| 🔖 Send end of month reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         "/* Day and time */",         {fldAEKQm9gFWWPbGF} = "Yes",    ...` |
| Last workday of the month date | formula | Formula — Formula: `WORKDAY(   DATEADD(     DATETIME_PARSE(DATETIME_FORMAT(TODAY(), 'YYYY-MM-01'), 'YYYY-MM-DD'),     1,...` |
| Today is last workday of the month? | formula | Formula — Formula: `IF(   IS_SAME(     TODAY(),     {fld0xkLfjlxXKaAdS}   ),   "Yes" ) ` |
| Title | singleSelect | Single select — Options: CEO, Creative Director, Graphic Designer, Office Manager, Plugin Developer, ... +14 more |
| Capabilities | multipleSelects | Multiple select — Options: PD, PM, GD, QA, WP, ... +13 more |
| Resource | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Active status | singleSelect | Single select — Options: Active, Inactive |
| Is active? | singleSelect | Single select — Options: Yes,  |
| Division allocations | singleLineText | Single line text |
| Staff record ID (Helm) | singleLineText | Single line text |
| Timezone | multipleRecordLinks | Link to **Timezones** |
| # hours from GMT/UTC | singleLineText | Single line text |
| Region | multipleSelects | Multiple select — Options: Africa, America, Antarctica, Asia, Atlantic, ... +4 more |
| Local time | dateTime | Date & Time |
| Local day | singleSelect | Single select — Options: Monday, Tuesday, Wednesday, Thursday, Friday, ... +2 more |
| Local day type | singleSelect | Single select — Options: Weekend, Weekday |
| Local YYYY-MM-DD | singleLineText | Single line text |
| Last sent daily timetracking reminder | dateTime | Date & Time |
| Hours since last sent daily timetracking reminder | formula | Formula — Formula: `IF(   AND(     {fldBm52KGLJpvAmRa},     {fldhYed54ez8muj8y}   ),   DATETIME_DIFF(     NOW(),     {fl...` |
| Record ID (PM) | singleLineText | Single line text |

### Views

- **Grid view** (grid)
- **🔖 Send daily timetracking reminder** (grid)
- **🔖 Send Friday timetracking reminder** (grid)
- **🔖 Send end of month reminder** (grid)
- **Test** (grid)
- **Refactor sync…** (grid)

---

## Staff periods

**Table ID:** `tblFTjDHJjWM9pYx9`

**Number of Fields:** 42

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | multilineText | Long text |
| Staff | multipleRecordLinks | Link to **Staff** |
| Start date (Xd) | number | Number — Precision: 0 decimals |
| Staff period record ID | multilineText | Long text |
| End date (Xd) | number | Number — Precision: 0 decimals |
| Date status | multilineText | Long text |
| Today (Xd) | number | Number — Precision: 0 decimals |
| Dates | multilineText | Long text |
| Total ratios | number | Number — Precision: 0 decimals |
| Category | singleLineText | Single line text |
| Resource | singleSelect | Single select — Options: Hourly, Salary |
| Freedcamp user | multipleLookupValues | Lookup |
| Staff Resource | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Capabilities | multipleSelects | Multiple select — Options: PD, PM, GD, QA, WP, ... +13 more |
| Resource (from Staff) | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Teams | multipleSelects | Multiple select — Options: Bright Hosting, Bright Plugins, Bright Vessel, Creative, Endeavor, ... +3 more |
| Time capacity | number | Number — Precision: 0 decimals |
| Start month | singleLineText | Single line text |
| End month | singleLineText | Single line text |
| Monthly cost | currency | Currency — Symbol: $ |
| Avg. monthly transaction | currency | Currency — Symbol: $ |
| # transactions | number | Number — Precision: 0 decimals |
| # transactions (Transactions) | number | Number — Precision: 0 decimals |
| # transactions (Manual Transactions) | number | Number — Precision: 0 decimals |
| Start date | date | Date |
| End date | date | Date |
| Start month start date | singleLineText | Single line text |
| Start month start date (Xd) | singleLineText | Single line text |
| End month end date | singleLineText | Single line text |
| End month end date (Xd) | singleLineText | Single line text |
| Division allocations | singleLineText | Single line text |
| ℹ️ Division allocations | multilineText | Long text |
| Total transactions | currency | Currency — Symbol: $ |
| Total transactions (Transactions) | currency | Currency — Symbol: $ |
| Total transactions (Manual Transactions) | currency | Currency — Symbol: $ |
| Staff record ID | multilineText | Long text |
| Start date # months from this month | number | Number — Precision: 0 decimals |
| End date # months from this month | number | Number — Precision: 0 decimals |
| Min # month from forecast sub-transactions | number | Number — Precision: 0 decimals |
| Max # month from forecast sub-transactions | number | Number — Precision: 0 decimals |
| Forecast months do not match staff period months? | multilineText | Long text |
| Total allocations | percent | Percent |

### Views

- **Grid view** (grid)

---

## Months

**Table ID:** `tblpI0qa4gALzQj5i`

**Number of Fields:** 27

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name (YY-MM MMM) | multilineText | Long text |
| Name non-primary (YY-MM MMM) | multilineText | Long text |
| Start date | date | Date |
| End date | date | Date |
| # workdays | number | Number — Precision: 0 decimals |
| % workdays through month | percent | Percent |
| # days | number | Number — Precision: 0 decimals |
| Date status | singleSelect | Single select — Options: Completed, Current, Future |
| Name (MMMM YYYY) | multilineText | Long text |
| First workday | date | Date |
| Last workday | date | Date |
| # months from this month | number | Number — Precision: 0 decimals |
| # quarters from this quarter | number | Number — Precision: 0 decimals |
| Days until last day | number | Number — Precision: 0 decimals |
| Days until Last workday | number | Number — Precision: 0 decimals |
| Start Date (X) | number | Number — Precision: 0 decimals |
| End Date (X) | number | Number — Precision: 0 decimals |
| % through month | percent | Percent |
| Start date (Xd) | number | Number — Precision: 0 decimals |
| End date (Xd) | number | Number — Precision: 0 decimals |
| Year (YYYY) | multilineText | Long text |
| Days comma-separated | multilineText | Long text |
| Project staff months | singleLineText | Single line text |
| Project months | singleLineText | Single line text |
| Staff months | singleLineText | Single line text |
| Total Hours Rollup (from Staff months) | rollup | Rollup |
| Total hours tracked Rollup (from Project months) | rollup | Rollup |

### Views

- **Grid view** (grid)

---

## Timezones

**Table ID:** `tblm0PuPpjATz383f`

**Number of Fields:** 8

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Timezone name | singleLineText | Single line text |
| Region | singleSelect | Single select — Options: Africa, America, Antarctica, Asia, Atlantic, ... +4 more |
| # hours from GMT/UTC | number | Number — Precision: 0 decimals |
| GMT +- | multilineText | Long text |
| UTC +- | multilineText | Long text |
| NOW() in timezone | dateTime | Date & Time |
| Local YYYY-MM-DD | singleLineText | Single line text |
| Staff | multipleRecordLinks | Link to **Staff** |

### Views

- **Grid view** (grid)

---
