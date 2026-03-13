# Bright Vessel PM — Airtable Base Documentation

This document describes the schema for the **Bright Vessel PM** Airtable base.

**Total Tables:** 14

## Table of Contents

1. [Projects](#projects)
2. [Staff](#staff)
3. [Timetracking](#timetracking)
4. [Staff periods](#staff-periods)
5. [Staff weeks](#staff-weeks)
6. [Weeks](#weeks)
7. [Project weeks](#project-weeks)
8. [Months](#months)
9. [Project staff months](#project-staff-months)
10. [Timezones](#timezones)
11. [Project months](#project-months)
12. [Staff months](#staff-months)
13. [Time Records](#time-records)
14. [Content Calendar](#content-calendar)

---

## Projects

**Table ID:** `tbl75Q4dSqLdKuk6y`

**Number of Fields:** 37

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldG1tLSJsj9ViHkM} != {fldVMVfVjjHaHnJEM},   "Project status, " ) & IF(   {fldT3Ofu5kYhVhhwp}...` |
| = Record ID (PM) | formula | Formula — Formula: `RECORD_ID()` |
| Record ID (PM) | singleLineText | Single line text |
| = Project status | formula | Formula — Formula: `IF(   AND(     {fldG1tLSJsj9ViHkM} != "Closed",     {fldgpadnBIcpfs8FX} >= 30,     {fldR447at061eriM...` |
| Project status | singleSelect | Single select — Options: Closed, Open |
| Earliest date | multipleLookupValues | Lookup |
| Latest date | multipleLookupValues | Lookup |
| % metric | formula | Formula — Formula: `SWITCH(   {flds7iY1E2d7XYqx5},   "Fixed budget", {fldabAJcXK4BdGpDV},   "Monthly budget", {fldPphmmg...` |
| Average monthly tracked | formula | Formula — Formula: `IF(   AND(     {flddXx43U7PweRclS} > 0,     {fld4f9RaXqfCbxxKe} > 0   ),   {flddXx43U7PweRclS} / {fl...` |
| % monthly pacing | formula | Formula — Formula: `IF(   AND(     {flds7iY1E2d7XYqx5} = "Monthly budget",     {fld8fRIPpXp0w54c4} > 0   ),   {fldmOlqXT...` |
| # months elapsed | formula | Formula — Formula: `IF(   AND(     {fldsxGewR1LJOOJjv},      {fldkcPEI0QoSoLdAG}   ), DATETIME_DIFF({fldkcPEI0QoSoLdAG},...` |
| Project week record IDs in order | rollup | Rollup — Returns: Single line text |
| Last modified project status | lastModifiedTime | Last modified time |
| % of total budget used | formula | Formula — Formula: `IF(   {fld8fRIPpXp0w54c4} > 0,   {flddXx43U7PweRclS} / {fld8fRIPpXp0w54c4} )` |
| Most recent timetracking | rollup | Rollup — Returns: Date |
| Total tracked hours | rollup | Rollup — Returns: Number |
| ID | singleLineText | Single line text |
| Description | singleLineText | Single line text |
| Team ID | singleLineText | Single line text |
| Team name | singleLineText | Single line text |
| Record ID | multilineText | Long text |
| Sync Source | externalSyncSource | Sync source |
| Trackabi timetracking | singleLineText | Single line text |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Freedcamp projects | singleLineText | Single line text |
| Total budgeted hours | number | Number — Precision: 0 decimals |
| Budget type | singleSelect | Single select — Options: Fixed budget, Monthly budget |
| Project weeks | multipleRecordLinks | Link to **Project weeks** |
| Project months | multipleRecordLinks | Link to **Project months** |
| Project staff months | multipleRecordLinks | Link to **Project staff months** |
| Group name | singleLineText | Single line text |
| Days since last timetracking | formula | Formula — Formula: `IF(   {fldZ72PogZRxuPCAJ},   WORKDAY_DIFF({fldZ72PogZRxuPCAJ}, TODAY()) )` |
| Days since last modified project status | formula | Formula — Formula: `IF(   {fldk7zaWObJSa4589},   WORKDAY_DIFF({fldk7zaWObJSa4589}, TODAY()) )` |
| Toggle copy fields | checkbox | Checkbox |
| 🔖 Copy fields | formula | Formula — Formula: `IF(AND({fld17vXGQIe0dPpTC} = 0,{fld376jC5vxNKn4DW}),"Yes")` |
| ℹ️ Group name | singleSelect | Single select — Options: Air Filter, Bright Hosting, Bright Plugins, Bright Schools, Bright Vessel, ... +18 more |

### Views

- **🔖 Copy fields** (grid)
- **🔨 Test** (grid)
- **Grid view** (grid)

---

## Staff

**Table ID:** `tblkoimVFR9sPNcJ0`

**Number of Fields:** 56

**Views:** 7

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Freedcamp user | singleLineText | Single line text |
| Latest modified timelog | multipleLookupValues | Lookup |
| Staff record ID (Local) | formula | Formula — Formula: `RECORD_ID()` |
| Staff weeks | multipleRecordLinks | Link to **Staff weeks** |
| Email | email | Email |
| Send timetracking reports & reminders | checkbox | Checkbox |
| Is between 4pm – 8pm local time? | formula | Formula — Formula: `IF(   {fldhYed54ez8muj8y},   IF(     AND(       VALUE(DATETIME_FORMAT({fldhYed54ez8muj8y}, 'HH')) >=...` |
| 🔖 Send daily timetracking reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         "/* Right day right time */",         {fldIVlHrXTRZukFaT} = "W...` |
| Last sent timetracking reminder | dateTime | Date & Time |
| Test candidate timetracking reminder | checkbox | Checkbox |
| Test candidate end of month reminder | checkbox | Checkbox |
| Logo URL (Sub) | formula | Formula — Formula: `SUBSTITUTE("http://drive.google.com/uc?export=view&id=1tBs_pM5oVCfmW2PAHzVL4N0C_-esR_sP", "_", "\\_"...` |
| Logo URL (Raw) | formula | Formula — Formula: `"http://drive.google.com/uc?export=view&id=1tBs_pM5oVCfmW2PAHzVL4N0C_-esR_sP"` |
| 🔖 Send Friday timetracking reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         "/* Day and time */",         {fldaMOrlWE6k9JoeM} = "Friday", ...` |
| Total hours timetracked today | rollup | Rollup — Returns: Number |
| Last synced timelog | multipleLookupValues | Lookup |
| Project staff months | multipleRecordLinks | Link to **Project staff months** |
| Test candidate friday timetracking reminder | checkbox | Checkbox |
| Last send Friday reminder | date | Date |
| Staff months | multipleRecordLinks | Link to **Staff months** |
| 🔖 Send end of month reminder? | formula | Formula — Formula: `IF(   OR(     AND(       AND(         "/* Day and time */",         {fldAEKQm9gFWWPbGF} = "Yes",    ...` |
| Last workday of the month date | formula | Formula — Formula: `WORKDAY(   DATEADD(     DATETIME_PARSE(DATETIME_FORMAT(TODAY(), 'YYYY-MM-01'), 'YYYY-MM-DD'),     1,...` |
| Today is last workday of the month? | formula | Formula — Formula: `IF(   IS_SAME(     TODAY(),     {fld0xkLfjlxXKaAdS}   ),   "Yes" ) ` |
| Title | singleSelect | Single select — Options: CEO, Creative Director, Graphic Designer, Office Manager, Plugin Developer, ... +14 more |
| Capabilities | multipleSelects | Multiple select — Options: PD, PM, GD, QA, WP, ... +13 more |
| Resource | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Staff periods | multipleRecordLinks | Link to **Staff periods** |
| Active status | singleSelect | Single select — Options: Active, Inactive |
| Is active? | singleSelect | Single select — Options: Yes,  |
| Division allocations | singleLineText | Single line text |
| Staff record ID (Helm) | singleLineText | Single line text |
| Earliest cost period start | date | Date |
| Latest cost period end | date | Date |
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
| Trackabi timetracking | singleLineText | Single line text |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| First name | multilineText | Long text |
| Sync Sources | multipleSelects | Multiple select — Options: Freedcamp, Trackabi |
| Avatar | multipleAttachments | Attachment |
| = Sync Sources | rollup | Rollup — Returns: Single line text |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldrEaSUwbaUpzpf6} != {fld1pUHyhbVYXkLRT},   "Sync Sources, " )` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldNEe1VhLL4TVhAB} = 0,     {fldrXLB37P6YfD14P} != ""   ),   "Yes" )` |
| [Edit staff] | url | URL |
| [Validation Alert: Timezone update] | formula | Formula — Formula: `IF(   AND(     {fld0L1DBg9f4iTkHs} = 1,     {fldca68qaiZnkvyrB} = ""   ),   'Click "Update staff pro...` |
| [Validation Alert: No alerts] | formula | Formula — Formula: `IF(   AND(     {fld0L1DBg9f4iTkHs} = 0   ),   'Select "Send timetracking reports & reminders" to rem...` |

### Views

- **Grid view** (grid)
- **🔖 Send daily timetracking reminder** (grid)
- **🔖 Send Friday timetracking reminder** (grid)
- **🔖 Send end of month reminder** (grid)
- **🔖 Copy fields** (grid)
- **Test** (grid)
- **Refactor sync…** (grid)

---

## Timetracking

**Table ID:** `tblLSuf6XaqcrN4Vy`

**Number of Fields:** 36

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Date logged | date | Date |
| Created time (GMT) | dateTime | Date & Time |
| Open task | button | Button |
| Project | multipleRecordLinks | Link to **Projects** |
| Staff | multipleRecordLinks | Link to **Staff** |
| Staff local time | multipleLookupValues | Lookup |
| Staff local YYYY-MM-DD | multipleLookupValues | Lookup |
| Staff timezone | multipleLookupValues | Lookup |
| First name | multipleLookupValues | Lookup |
| Last modified time | lastModifiedTime | Last modified time |
| = Month | multipleRecordLinks | Link to **Months** |
| = Week | multipleRecordLinks | Link to **Weeks** |
| Project name | singleLineText | Single line text |
| Description | singleLineText | Single line text |
| Hours | number | Number — Precision: 2 decimals |
| Start time | singleLineText | Single line text |
| Logged time (Duration) | duration | Duration |
| Monday that week | date | Date |
| = Project week (PM) | multipleRecordLinks | Link to **Project weeks** |
| = Staff week (PM) | multipleRecordLinks | Link to **Staff weeks** |
| = Project staff month (PM) | multipleRecordLinks | Link to **Project staff months** |
| = Staff month (PM) | multipleRecordLinks | Link to **Staff months** |
| = Project month (PM) | multipleRecordLinks | Link to **Project months** |
| Sync Source | externalSyncSource | Sync source |
| [Task URL] | url | URL |
| [Time URL] | url | URL |
| ℹ️ Project name | singleSelect | Single select — Options: Meetings, Reports - Details - Progress - Conversations, PRO - Order Delivery & Pickup Date Time, FREE - COSM, Research, ... +455 more |
| Group name | singleLineText | Single line text |
| Staff record ID (PM) | rollup | Rollup — Returns: Single line text |
| Timezone | multipleLookupValues | Lookup |
| Start time (Local) | formula | Formula — Formula: `IF(   {fldQqM1G9b3yYZCmI},   DATETIME_PARSE(     DATETIME_FORMAT(       SET_TIMEZONE(         {fldQq...` |
| Start time (Local string) | formula | Formula — Formula: `IF(   {fldXPbq451fue2hr5},   IF(   {fldQqM1G9b3yYZCmI},     DATETIME_FORMAT(       SET_TIMEZONE(    ...` |
| Start time (Local YYYY-MM-DD) | formula | Formula — Formula: `IF(   {fldXPbq451fue2hr5},   DATETIME_FORMAT(SET_TIMEZONE({fldXPbq451fue2hr5}, {fldPP64n8AHgAqQyK}),...` |
| Start time (GMT YYYY-MM-DD) | formula | Formula — Formula: `IF(   {fldQqM1G9b3yYZCmI},   DATETIME_FORMAT(DATETIME_PARSE({fldQqM1G9b3yYZCmI}, "X"), "YYYY-MM-DD")...` |
| Timelog is staff's local today? | formula | Formula — Formula: `IF(   AND(     {fldgTel50SdFu9BJX},     {fldgTel50SdFu9BJX} = {fldiYcdiIYZdaoqfo}   ),   "Yes" )` |

### Views

- **🔨 Test** (grid)

---

## Staff periods

**Table ID:** `tblFTjDHJjWM9pYx9`

**Number of Fields:** 41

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

## Staff weeks

**Table ID:** `tblBOI1eL5IHtUv8J`

**Number of Fields:** 23

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| W/c | formula | Formula — Formula: `IF(   {fldHM8AScnPGI7crH},   "W/c " & DATETIME_FORMAT({fldHM8AScnPGI7crH}, "Do MMMM YYYY") )` |
| Freedcamp timetracking | singleLineText | Single line text |
| # Timelogs | count | Count |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Email (Staff) | multipleLookupValues | Lookup |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fld0ZIyMMWaH5UAaX} = 0,     {fld9XKU9rxBvUqd9D} != ""   ),   "Yes" )` |
| = Staff | formula | Formula — Formula: `IF(   {fldmk6Wm2jpzNWcFD},   {fldmk6Wm2jpzNWcFD},   IF(     FIND(       "👤",       {fldgeosoLIPcNGPS...` |
| Total Hours | rollup | Rollup — Returns: Number |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldmk6Wm2jpzNWcFD} != {fldFm2u7VwhRZfYt3},   "Staff, " ) & IF(   {fld3N3qTSzsrJmeeU} != {fldH...` |
| Toggle copy fields | checkbox | Checkbox |
| Projects | rollup | Rollup — Returns: Single line text |
| Staff record ID | rollup | Rollup — Returns: Single line text |
| = Week | formula | Formula — Formula: `   IF(     FIND(       "🗓️",       {fldgeosoLIPcNGPSx}     ),     TRIM(REGEX_EXTRACT({fldgeosoLIPcNG...` |
| Monday that week | formula | Formula — Formula: `IF(   {fldHT3EvWbM3RjHRP},   DATEADD(     DATEADD(       DATETIME_PARSE(LEFT({fldHT3EvWbM3RjHRP}, 4)...` |
| # weeks from this week | formula | Formula — Formula: `ROUND((DATETIME_FORMAT({fldHM8AScnPGI7crH}, 'X') - DATETIME_FORMAT(DATEADD(TODAY(), 1-IF(WEEKDAY(TOD...` |
| Date status | formula | Formula — Formula: `IF(   {fldvzJIb5xxaPCItN} = 0, "Current",   IF(     {fldvzJIb5xxaPCItN} > 0, "Future",     IF(      ...` |
| Weekly target hours | formula | Formula — Formula: `40` |
| Highlight | formula | Formula — Formula: `IF(   {fldvzJIb5xxaPCItN} < 0,   IF(     {fldYVHsrETWfCdVA2} > {flduQadOFAveyOEfu},     "Over target...` |
| Week | multipleRecordLinks | Link to **Weeks** (single) |
| % of target | formula | Formula — Formula: `IF(   {flduQadOFAveyOEfu} > 0,   {fldYVHsrETWfCdVA2} / {flduQadOFAveyOEfu} )` |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Created | createdTime | Created time |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Weeks

**Table ID:** `tblgJLgbmZDPkQlLJ`

**Number of Fields:** 6

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Staff weeks | multipleRecordLinks | Link to **Staff weeks** |
| Project weeks | multipleRecordLinks | Link to **Project weeks** |
| Start date | multipleLookupValues | Lookup |
| Trackabi timetracking | singleLineText | Single line text |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |

### Views

- **Grid view** (grid)

---

## Project weeks

**Table ID:** `tblTmmi8r3vUjQ8bG`

**Number of Fields:** 24

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| = Project | formula | Formula — Formula: `IF(   {fldNe3PloYdRzUAXz},   {fldNe3PloYdRzUAXz},   IF(     FIND(       "🚀",       {fldU1BoP3JLj8NXZ...` |
| Project | multipleRecordLinks | Link to **Projects** (single) |
| Total budgeted hours | multipleLookupValues | Lookup |
| = Week | formula | Formula — Formula: `   IF(     FIND(       "🗓️",       {fldU1BoP3JLj8NXZK}     ),     TRIM(REGEX_EXTRACT({fldU1BoP3JLj8N...` |
| Project week record IDs in order | multipleLookupValues | Lookup |
| Week | multipleRecordLinks | Link to **Weeks** (single) |
| Start date | multipleLookupValues | Lookup |
| Total hours tracked | rollup | Rollup — Returns: Number |
| Total previous hours tracked | rollup | Rollup — Returns: Number |
| Total cumulative hours | formula | Formula — Formula: `{fldr2oBgviDKKbS4l} + {fldIYNKoTdH8PYY0Z}` |
| = Previous weeks | formula | Formula — Formula: `IF(   {fldzwUN0GAQ7Agxoa},   IF(     AND(       "/* Has one ID before it */",       FIND({fldvbWrzSm...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldog9sDLkFSSABXO} = 0,     {fldSYxkSBa7lzPS7Z} != ""   ),   "Yes" )` |
| Previous weeks | multipleRecordLinks | Link to **Project weeks** |
| Record ID | formula | Formula — Formula: `RECORD_ID()` |
| Freedcamp timetracking | singleLineText | Single line text |
| Future weeks | multipleRecordLinks | Link to **Project weeks** |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fldNe3PloYdRzUAXz} != {fldhIFd1Tpq4ctBRm}, "Project, ") & IF({fldwCrdkUyPZ5NrpX} != {fldaB35weri...` |
| Count previous weeks | count | Count |
| Previous weeks record IDs | rollup | Rollup — Returns: Single line text |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Sync Source | multipleLookupValues | Lookup |
| Freedcamp projects | singleLineText | Single line text |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Months

**Table ID:** `tblpI0qa4gALzQj5i`

**Number of Fields:** 29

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
| Project staff months | multipleRecordLinks | Link to **Project staff months** |
| Project months | multipleRecordLinks | Link to **Project months** |
| Staff months | multipleRecordLinks | Link to **Staff months** |
| Total Hours Rollup (from Staff months) | rollup | Rollup — Returns: Number |
| Total hours tracked Rollup (from Project months) | rollup | Rollup — Returns: Number |
| Trackabi timetracking | singleLineText | Single line text |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |

### Views

- **Grid view** (grid)

---

## Project staff months

**Table ID:** `tblLucQXU2wy8dejX`

**Number of Fields:** 19

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Avatar | multipleLookupValues | Lookup |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldoScQW3N4d0V8IB} = 0,     {fldnbMKsOljhgQONT} != ""   ),   "Yes" )` |
| Freedcamp timetracking | singleLineText | Single line text |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fldqTZqVK9naJfexm} != {fld26xxF0kqGZtl42}, "Project, ") & IF({fldsbwtzCBjQXIOCY} != {fldbRUdwOF4...` |
| = Staff | formula | Formula — Formula: `IF(   {fldsbwtzCBjQXIOCY},   {fldsbwtzCBjQXIOCY},   IF(     FIND(       "👤",       {fldRY9iI2LWbBpmH...` |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| = Project | formula | Formula — Formula: `IF(   {fldqTZqVK9naJfexm},   {fldqTZqVK9naJfexm},   IF(     FIND(       "🚀",       {fldRY9iI2LWbBpmH...` |
| Project | multipleRecordLinks | Link to **Projects** (single) |
| = Month | formula | Formula — Formula: `IF(   {fld8h770fzgUHknaG},   {fld8h770fzgUHknaG},   IF(     FIND(       "🗓️",       {fldRY9iI2LWbBpm...` |
| Project name | multipleLookupValues | Lookup |
| Month | multipleRecordLinks | Link to **Months** (single) |
| Start date | multipleLookupValues | Lookup |
| End date | multipleLookupValues | Lookup |
| Total hours tracked | rollup | Rollup — Returns: Number |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Created | createdTime | Created time |
| Freedcamp projects | singleLineText | Single line text |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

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

## Project months

**Table ID:** `tblYwo2czuzy9YPzH`

**Number of Fields:** 17

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Project | multipleRecordLinks | Link to **Projects** (single) |
| = Project | formula | Formula — Formula: `IF(   {fld9pncLo09KhE1V3},   {fld9pncLo09KhE1V3},   IF(     FIND(       "🚀",       {fld46nVIqsUrqLzt...` |
| Total budgeted hours (from Project) | multipleLookupValues | Lookup |
| Budget type (from Project) | multipleLookupValues | Lookup |
| Month | multipleRecordLinks | Link to **Months** (single) |
| Start date | multipleLookupValues | Lookup |
| End date | multipleLookupValues | Lookup |
| Freedcamp timetracking | singleLineText | Single line text |
| = Month | formula | Formula — Formula: `IF(   {fldzNsNpDrprolKwj},   {fldzNsNpDrprolKwj},   IF(     FIND(       "🗓️",       {fld46nVIqsUrqLz...` |
| Monthly budget | formula | Formula — Formula: `IF(   {fldZA6p0HZoSzjyZw} = "Monthly budget",   {flduPD3Nemmj7XIOK} )` |
| Total hours tracked | rollup | Rollup — Returns: Number |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF({fld9pncLo09KhE1V3} != {fldNCEHjqHAUMfp1z}, "Project, ") & IF({fldzNsNpDrprolKwj} != {fldzC9xwEN1...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldsS4CUgcub2ChUA} = 0,     {fldPyuNr3B8aO4zK4} != ""   ),   "Yes" )` |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Freedcamp projects | singleLineText | Single line text |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Staff months

**Table ID:** `tblQY897dvkHxFRta`

**Number of Fields:** 28

**Views:** 2

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| ℹ️ Full name | rollup | Rollup — Returns: Single line text |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Month | multipleRecordLinks | Link to **Months** (single) |
| Friendly name | multipleLookupValues | Lookup |
| # months from this month | multipleLookupValues | Lookup |
| Date status (from Month) | multipleLookupValues | Lookup |
| % workdays through month | multipleLookupValues | Lookup |
| # workdays | multipleLookupValues | Lookup |
| Freedcamp timetracking | singleLineText | Single line text |
| Total Hours | rollup | Rollup — Returns: Number |
| Hours snapshot at End of month reminder | number | Number — Precision: 2 decimals |
| = Month | formula | Formula — Formula: `   IF(     FIND(       "🗓️",       {fldH1Rd7u3elYXzcu}     ),     TRIM(REGEX_EXTRACT({fldH1Rd7u3elYX...` |
| = Staff | formula | Formula — Formula: `IF(   {fldB79Czd82Y0JzX6},   {fldB79Czd82Y0JzX6},   IF(     FIND(       "👤",       {fldH1Rd7u3elYXzc...` |
| Toggle copy fields | checkbox | Checkbox |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldB79Czd82Y0JzX6} != {fldjWX3gIV7Zs8ZDm},   "Staff, " ) & IF(   {fldA8luPzwSKAoVjG} != {fldb...` |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {flduY3onGPjELEgqA} = 0,     {fldTpdCGIeFmNRQaa} != ""   ),   "Yes" )` |
| Projects | rollup | Rollup — Returns: Single line text |
| Staff record ID | rollup | Rollup — Returns: Single line text |
| Monthly target hours | formula | Formula — Formula: `8 * {fldgBHd7v8ew6dGM6}` |
| % of target | formula | Formula — Formula: `IF(   {fldEzVmjD0Ewe6EzE} > 0,   {fldNCLWvApfx6KhLI} / {fldEzVmjD0Ewe6EzE} )` |
| Highlight | formula | Formula — Formula: `IF(   {fldvhplGMoZT8x1Vp} < 0,   IF(     {fldNCLWvApfx6KhLI} > {fldEzVmjD0Ewe6EzE},     "Over target...` |
| # Timelogs | count | Count |
| Send timetracking reports & reminders | multipleLookupValues | Lookup |
| Timezone | multipleLookupValues | Lookup |
| Active status | multipleLookupValues | Lookup |
| Timetracking | multipleRecordLinks | Link to **Timetracking** |
| Created | createdTime | Created time |

### Views

- **Grid view** (grid)
- **🔖 Copy fields** (grid)

---

## Time Records

**Table ID:** `tblQXgsid8924Gavf`

**Number of Fields:** 14

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Item Title | singleLineText | Single line text |
| Name | multilineText | Long text |
| Type | singleSelect | Single select — Options: Time |
| Project Group | singleSelect | Single select — Options: Management, Web Development Projects, Bright Vessel, Bright Hosting, Endeavor Schools, ... +4 more |
| Project | singleSelect | Single select — Options: America's Super Pawn \| Management, Ashley Hill \| Rebuild, Belle's Wax Studio, Belle's Wax Studio \| Management, Blalock Walters \| Management, ... +41 more |
| Date | dateTime | Date & Time |
| Created By | singleSelect | Single select — Options: Romina Bocon, Julieta Geraci, Alfred Liwanag, Thomas , Yasir Chaudhry, ... +9 more |
| Date Created | dateTime | Date & Time |
| Assigned To | singleSelect | Single select — Options: Romina Bocon, Julieta Geraci, Alfred Liwanag, Thomas , Yasir Chaudhry, ... +11 more |
| Completed | checkbox | Checkbox |
| Time (h) | number | Number — Precision: 2 decimals |
| Time (decimal) | number | Number — Precision: 2 decimals |
| Tags | multipleSelects | Multiple select — Options: Development Time, Meeting Time, Marketing Time, QA Time, Management Time, ... +1 more |
| Item Url | url | URL |

### Views

- **Grid view** (grid)

---

## Content Calendar

**Table ID:** `tbloAPqDnTy5IMuqu`

**Number of Fields:** 12

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Planned Topic | singleLineText | Single line text |
| Notes | richText | Rich text |
| Assignee | singleCollaborator | singleCollaborator |
| Status | singleSelect | Single select — Options: Todo, In progress, Done, Status, Needs Review, ... +2 more |
| Attachments | multipleAttachments | Attachment |
| Task Type | singleSelect | Single select — Options: Creative Production, Posting, Both, Other |
| Brand | singleSelect | Single select — Options: Bright Vessel, Bright Plugins, Bright Hosting |
| Weekday | singleSelect | Single select — Options: Monday, Tuesday, Wednesday, Thursday, Friday, ... +2 more |
| Due Date | dateTime | Date & Time |
| Content Type | singleSelect | Single select — Options: Blog Post, Video, Newsletter, Carousel, Case Study, ... +1 more |
| Category | singleSelect | Single select — Options: Case Study, Educational, Product Update, Thought Leadership, Newsletter Recap, ... +2 more |
| Attachment | multipleAttachments | Attachment |

### Views

- **Grid view** (grid)

---
