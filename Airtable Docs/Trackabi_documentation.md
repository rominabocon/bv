# Trackabi — Airtable Base Documentation

This document describes the schema for the **Trackabi** Airtable base.

**Total Tables:** 6

## Table of Contents

1. [Trackabi projects](#trackabi-projects)
2. [Trackabi users](#trackabi-users)
3. [Trackabi clients](#trackabi-clients)
4. [Trackabi timetracking](#trackabi-timetracking)
5. [Staff](#staff)
6. [Timezones](#timezones)

---

## Trackabi projects

**Table ID:** `tbl2BasPXKGTw3LYm`

**Number of Fields:** 23

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldtieQ93WdAA9SiH} != {fldR3U8tNK6B9o1v2},   "Client, " ) & IF(   {fld9n3OEMvvs5SHRo} != {fld...` |
| Client ID | singleLineText | Single line text |
| Trackabi client | multipleRecordLinks | Link to **Trackabi clients** |
| Assigned members IDs | singleLineText | Single line text |
| Assigned members | multipleRecordLinks | Link to **Trackabi users** |
| Name | singleLineText | Single line text |
| Description | singleLineText | Single line text |
| Start date | date | Date |
| End date | date | Date |
| Hourly rate | number | Number — Precision: 2 decimals |
| Trackabi timetracking | multipleRecordLinks | Link to **Trackabi timetracking** |
| Cost hourly rate | number | Number — Precision: 2 decimals |
| Currency | singleLineText | Single line text |
| Estimate units | singleLineText | Single line text |
| Not billable | checkbox | Checkbox |
| Team ID | singleLineText | Single line text |
| Team name | singleLineText | Single line text |
| Toggle copy filelds | checkbox | Checkbox |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {fldXV93dlKneComup} = 0,     {fldkQl39pdVdAi8oA} != ""   ),   "Yes" )` |
| Record ID | formula | Formula — Formula: `RECORD_ID()` |
| Record ID (PM) | singleLineText | Single line text |
| ⬇️ Group name | formula | Formula — Formula: `"No group"` |

### Views

- **🔖 Copy fields** (grid)
- **➡️ Sync to Master projects** (grid)
- **Grid view** (grid)

---

## Trackabi users

**Table ID:** `tbl0nL1EcMdbjo1T9`

**Number of Fields:** 19

**Views:** 3

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Staff | multipleRecordLinks | Link to **Staff** (single) |
| Staff record ID (PM) | rollup | Rollup — Returns: Single line text |
| Full name | formula | Formula — Formula: `IF(   {fldz9bzvpIOMK3LFJ},   {fldz9bzvpIOMK3LFJ},   IF(     {fld4kj8LOwgUEnrCx},     " " & {fld4kj8L...` |
| Trackabi timetracking | multipleRecordLinks | Link to **Trackabi timetracking** |
| Number of timelogs | count | Count |
| Timetracking JSON | rollup | Rollup — Returns: Single line text |
| Timetracking IDs | multipleLookupValues | Lookup |
| First name | singleLineText | Single line text |
| Last name | singleLineText | Single line text |
| Email | email | Email |
| Avatar | multipleAttachments | Attachment |
| Birthdate | date | Date |
| Notes | multilineText | Long text |
| Phone | phoneNumber | Phone number |
| Matched to staff | checkbox | Checkbox |
| Assigned to Trackabi projects | multipleRecordLinks | Link to **Trackabi projects** |
| Last synced timelogs | dateTime | Date & Time |
| Most recent timelog | multipleLookupValues | Lookup |

### Views

- **Grid view** (grid)
- **🔖 Match to Staff** (grid)
- **🔴 No matching Staff** (grid)

---

## Trackabi clients

**Table ID:** `tbl1kUW6gYkktk7IH`

**Number of Fields:** 6

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| Name | singleLineText | Single line text |
| Projects | multipleRecordLinks | Link to **Trackabi projects** |
| Project names | multipleLookupValues | Lookup |
| Notes | singleLineText | Single line text |
| Logo | multipleAttachments | Attachment |

### Views

- **Grid view** (grid)

---

## Trackabi timetracking

**Table ID:** `tblkXD5kNIBQgNPeq`

**Number of Fields:** 37

**Views:** 5

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 ID | singleLineText | Single line text |
| ⚙️ Fields to copy | formula | Formula — Formula: `IF(   {fldyLh35xWk3KKl9k} != {fldAU1pwH1zIAxNE4},   "User, " ) & IF(   {flduaZcY9KHSOCZQ7} != {fldWl...` |
| Member ID | singleLineText | Single line text |
| Trackabi user | multipleRecordLinks | Link to **Trackabi users** (single) |
| Project ID | singleLineText | Single line text |
| Trackabi project | multipleRecordLinks | Link to **Trackabi projects** (single) |
| Staff (Trackabi user) | multipleLookupValues | Lookup |
| Project name | multipleLookupValues | Lookup |
| = Month | formula | Formula — Formula: `IF(   {fldGaLDzMqunOs0wi},   DATETIME_FORMAT({fldGaLDzMqunOs0wi}, "YY-MM MMM") )` |
| Date logged | date | Date |
| Description | singleLineText | Single line text |
| Logged time | singleLineText | Single line text |
| ⏰ Logged time (Hours) | formula | Formula — Formula: `IF(   {fldRPQlSQU9lxbl2M},   VALUE(MID({fldRPQlSQU9lxbl2M}, 1, 2))    +    (VALUE(MID({fldRPQlSQU9lx...` |
| Duration test | formula | Formula — Formula: `IF(   AND(     {fldTTEqT2Xs1mQ5NT},     {fldXf757ohK0Hi60A}   ),   (     VALUE(       DATETIME_FORMA...` |
| Billable | singleLineText | Single line text |
| ⏰ Billable time (Hours, Decimal) | formula | Formula — Formula: `IF(   {fldOX9NRMchtSV1lu},   VALUE(MID({fldOX9NRMchtSV1lu}, 1, 2))    +    (VALUE(MID({fldOX9NRMchtS...` |
| Start time | singleLineText | Single line text |
| End time | singleLineText | Single line text |
| Time type | singleLineText | Single line text |
| Logged time (Duration) | formula | Formula — Formula: `{fldzSbBidaDLII4EP} * 3600` |
| Toggle copy fields | checkbox | Checkbox |
| 🔖 Copy fields | formula | Formula — Formula: `IF(   AND(     {flduPchHYZD9S03Kg} = 0,     {fldfly8wfFG6xrXFa} != ""   ),   "Yes" )` |
| JSON Lookup for Payload | formula | Formula — Formula: `'{ "id": "' & {fld9Bm3dUjxRMVg5G} & '", "recordId": "' & RECORD_ID() & '" }'` |
| Monday that week | formula | Formula — Formula: `IF(   {fldGaLDzMqunOs0wi},   DATEADD({fldGaLDzMqunOs0wi}, -MOD(WEEKDAY({fldGaLDzMqunOs0wi}) - 1, 7),...` |
| = Week | formula | Formula — Formula: `IF(   {fldd1Rws8sYIZjTMd},   IF(     AND(       DATETIME_FORMAT({fldd1Rws8sYIZjTMd}, "WW") < 26,    ...` |
| Project record ID (PM) | rollup | Rollup — Returns: Single line text |
| Staff record ID (PM) | rollup | Rollup — Returns: Single line text |
| = Project week (PM) | formula | Formula — Formula: `IF(   AND(     {fld0dVzZq6FMtXOGx},      {fldkPJIMPNaRrdRY8}   ),   "🚀" & {fld0dVzZq6FMtXOGx} & "🚀 /...` |
| = Staff week (PM) | formula | Formula — Formula: `IF(   AND(     {fldCwHzMaKRI90Tou},      {fldkPJIMPNaRrdRY8}   ),   "👤" & {fldCwHzMaKRI90Tou} & "👤 /...` |
| = Project staff month (PM) | formula | Formula — Formula: `IF(   AND(     {fld0dVzZq6FMtXOGx},      {fldCwHzMaKRI90Tou},      {fld45IKpyA18xlGy0}   ),   "🚀" & ...` |
| = Staff month (PM) | formula | Formula — Formula: `IF(   AND(     {fldCwHzMaKRI90Tou},      {fld45IKpyA18xlGy0}   ),   "👤" & {fldCwHzMaKRI90Tou} & "👤" ...` |
| = Project month (PM) | formula | Formula — Formula: `IF(   AND(     {fld0dVzZq6FMtXOGx},      {fld45IKpyA18xlGy0}   ),   "🚀" & {fld0dVzZq6FMtXOGx} & "🚀" ...` |
| = Project (PM) | formula | Formula — Formula: `{fld0dVzZq6FMtXOGx}` |
| = Staff (PM) | formula | Formula — Formula: `{fldCwHzMaKRI90Tou}` |
| ℹ️ Project name | formula | Formula — Formula: `{fldMSRawswbSoctjL}` |
| Created time (GMT) | formula | Formula — Formula: `IF(   {fldTTEqT2Xs1mQ5NT},   DATETIME_PARSE(     DATETIME_FORMAT({fldGaLDzMqunOs0wi}, "YYYY-MM-DD") ...` |
| Created in Airtable | createdTime | Created time |

### Views

- **🔖 Copy fields** (grid)
- **✅ Toggled** (grid)
- **Grid view** (grid)
- **➡️ Sync to PM** (grid)
- **Test** (grid)

---

## Staff

**Table ID:** `tblPvpgLHB5mTm8Yk`

**Number of Fields:** 25

**Views:** 1

### Fields

| Field Name | Type | Details |
|------------|------|---------|
| 🔑 Name | singleLineText | Single line text |
| Email | email | Email |
| Title | singleSelect | Single select — Options: CEO, Creative Director, Graphic Designer, Office Manager, Plugin Developer, ... +14 more |
| Capabilities | multipleSelects | Multiple select — Options: PD, PM, GD, QA, WP, ... +13 more |
| Resource | multipleSelects | Multiple select — Options: Hourly, W2 - Salary, Salary, Special |
| Staff periods | singleLineText | Single line text |
| Active status | multilineText | Long text |
| Is active? | multilineText | Long text |
| Division allocations | singleLineText | Single line text |
| Staff record ID (Helm) | multilineText | Long text |
| Earliest cost period start | date | Date |
| Latest cost period end | date | Date |
| Timezone | singleLineText | Single line text |
| # hours from GMT/UTC | singleLineText | Single line text |
| Region | multipleSelects | Multiple select — Options: Africa, America, Antarctica, Asia, Atlantic, ... +4 more |
| Local time | singleLineText | Single line text |
| Local day | singleSelect | Single select — Options: Monday, Tuesday, Wednesday, Thursday, Friday, ... +2 more |
| Local day type | singleSelect | Single select — Options: Weekend, Weekday |
| Local YYYY-MM-DD | singleLineText | Single line text |
| Trackabi users | multipleRecordLinks | Link to **Trackabi users** |
| Record ID (PM) | singleLineText | Single line text |
| First name | multilineText | Long text |
| Avatar | multipleAttachments | Attachment |
| [Edit staff] | multilineText | Long text |
| 🔍 Names to match | multilineText | Long text |

### Views

- **Grid view** (grid)

---

## Timezones

**Table ID:** `tblpZ4gtGOI2WYpWA`

**Number of Fields:** 7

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
| Local YYYY-MM-DD | multilineText | Long text |

### Views

- **Grid view** (grid)

---
