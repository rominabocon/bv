import json
import os

def get_field_type_description(field):
    """Generate a human-readable description of a field type."""
    field_type = field.get("type", "unknown")
    options = field.get("options", {})
    
    type_descriptions = {
        "singleLineText": "Single line text",
        "multilineText": "Long text",
        "email": "Email",
        "url": "URL",
        "phoneNumber": "Phone number",
        "number": "Number",
        "currency": "Currency",
        "percent": "Percent",
        "date": "Date",
        "dateTime": "Date & Time",
        "duration": "Duration",
        "checkbox": "Checkbox",
        "singleSelect": "Single select",
        "multipleSelects": "Multiple select",
        "multipleRecordLinks": "Link to another record",
        "multipleLookupValues": "Lookup",
        "rollup": "Rollup",
        "count": "Count",
        "formula": "Formula",
        "createdTime": "Created time",
        "lastModifiedTime": "Last modified time",
        "createdBy": "Created by",
        "lastModifiedBy": "Last modified by",
        "autoNumber": "Auto number",
        "barcode": "Barcode",
        "rating": "Rating",
        "richText": "Rich text",
        "multipleAttachments": "Attachment",
        "button": "Button",
        "externalSyncSource": "Sync source",
        "aiText": "AI generated text"
    }
    
    base_type = type_descriptions.get(field_type, field_type)
    
    # Add extra details based on field type
    extra_info = []
    
    if field_type == "currency" and "symbol" in options:
        extra_info.append(f"Symbol: {options['symbol']}")
    
    if field_type == "number" and "precision" in options:
        extra_info.append(f"Precision: {options['precision']} decimals")
    
    if field_type == "singleSelect" or field_type == "multipleSelects":
        choices = options.get("choices", [])
        if choices:
            choice_names = [c.get("name", "") for c in choices[:5]]
            if len(choices) > 5:
                choice_names.append(f"... +{len(choices) - 5} more")
            extra_info.append(f"Options: {', '.join(choice_names)}")
    
    if field_type == "formula":
        formula = options.get("formula", "")
        if formula:
            # Truncate long formulas
            if len(formula) > 100:
                formula = formula[:100] + "..."
            extra_info.append(f"Formula: `{formula}`")
    
    if field_type == "rollup":
        result = options.get("result")
        if result:
            result_type = result.get("type", "")
            if result_type:
                extra_info.append(f"Returns: {type_descriptions.get(result_type, result_type)}")
    
    if field_type == "multipleRecordLinks":
        linked_table = options.get("linkedTableId", "")
        if linked_table:
            extra_info.append(f"Linked table ID: `{linked_table}`")
        if options.get("prefersSingleRecordLink"):
            extra_info.append("(Single link)")
    
    if extra_info:
        return f"{base_type} — {'; '.join(extra_info)}"
    return base_type


def generate_markdown_for_base(json_file, base_name):
    """Generate markdown documentation for a single Airtable base."""
    with open(json_file, 'r') as f:
        data = json.load(f)
    
    tables = data.get("tables", [])
    
    # Build a lookup for table IDs to names
    table_lookup = {t["id"]: t["name"] for t in tables}
    
    md_lines = []
    md_lines.append(f"# {base_name.replace('_', ' ')} — Airtable Base Documentation\n")
    md_lines.append(f"This document describes the schema for the **{base_name.replace('_', ' ')}** Airtable base.\n")
    md_lines.append(f"**Total Tables:** {len(tables)}\n")
    
    # Table of Contents
    md_lines.append("## Table of Contents\n")
    for i, table in enumerate(tables, 1):
        table_name = table.get("name", "Unnamed")
        anchor = table_name.lower().replace(" ", "-").replace("(", "").replace(")", "").replace("/", "")
        md_lines.append(f"{i}. [{table_name}](#{anchor})")
    md_lines.append("\n---\n")
    
    # Generate documentation for each table
    for table in tables:
        table_name = table.get("name", "Unnamed")
        table_id = table.get("id", "")
        primary_field_id = table.get("primaryFieldId", "")
        fields = table.get("fields", [])
        views = table.get("views", [])
        
        md_lines.append(f"## {table_name}\n")
        md_lines.append(f"**Table ID:** `{table_id}`\n")
        md_lines.append(f"**Number of Fields:** {len(fields)}\n")
        
        if views:
            md_lines.append(f"**Views:** {len(views)}\n")
        
        # Fields table
        md_lines.append("### Fields\n")
        md_lines.append("| Field Name | Type | Details |")
        md_lines.append("|------------|------|---------|")
        
        for field in fields:
            field_name = field.get("name", "Unnamed")
            field_id = field.get("id", "")
            is_primary = "🔑 " if field_id == primary_field_id else ""
            
            # Get field type description with details
            type_desc = get_field_type_description(field)
            
            # Handle linked tables - resolve table names
            if field.get("type") == "multipleRecordLinks":
                linked_table_id = field.get("options", {}).get("linkedTableId", "")
                linked_table_name = table_lookup.get(linked_table_id, linked_table_id)
                type_desc = f"Link to **{linked_table_name}**"
                if field.get("options", {}).get("prefersSingleRecordLink"):
                    type_desc += " (single)"
            
            if field.get("type") == "multipleLookupValues":
                type_desc = "Lookup"
            
            # Escape pipe characters in field names and descriptions
            field_name_escaped = field_name.replace("|", "\\|")
            type_desc_escaped = type_desc.replace("|", "\\|").replace("\n", " ")
            
            md_lines.append(f"| {is_primary}{field_name_escaped} | {field.get('type', 'unknown')} | {type_desc_escaped} |")
        
        md_lines.append("")
        
        # Views section
        if views:
            md_lines.append("### Views\n")
            for view in views:
                view_name = view.get("name", "Unnamed")
                view_type = view.get("type", "unknown")
                md_lines.append(f"- **{view_name}** ({view_type})")
            md_lines.append("")
        
        md_lines.append("---\n")
    
    return "\n".join(md_lines)


def main():
    # Find all schema JSON files
    json_files = [f for f in os.listdir(".") if f.endswith("_schema.json")]
    
    if not json_files:
        print("No schema JSON files found!")
        return
    
    print(f"Found {len(json_files)} schema files to process...\n")
    
    for json_file in json_files:
        base_name = json_file.replace("_schema.json", "")
        output_file = f"{base_name}_documentation.md"
        
        print(f"Processing {json_file}...")
        
        try:
            markdown = generate_markdown_for_base(json_file, base_name)
            
            with open(output_file, 'w') as f:
                f.write(markdown)
            
            print(f"  ✓ Generated {output_file}")
        except Exception as e:
            print(f"  ✗ Error: {e}")
    
    print("\n✅ Documentation generation complete!")
    print("Check your folder for the .md files.")


if __name__ == "__main__":
    main()
