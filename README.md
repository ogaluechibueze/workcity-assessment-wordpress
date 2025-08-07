# Workcity Client Projects – WordPress Plugin

##  Overview
This plugin adds a **Custom Post Type** for Client Projects, complete with:
- Meta fields (Client Name, Status, Deadline)
- Shortcode for displaying projects in a table
- AJAX filters for project status
- REST API support

---

##  Features
- **Custom Post Type**: `client_project`
- **Meta Fields**:
  - Client Name
  - Status (pending, in-progress, completed)
  - Deadline
- **Shortcode** `[workcity_projects]` to list projects
- **AJAX Filtering** by status
- **REST API Endpoint**:
  - `/wp-json/workcity/v1/projects`
  - Supports `?status=pending` etc.

---

##  Folder Structure
        workcity-client-projects/
        includes/
        post-types.php
        meta-fields.php
        shortcode.php
        ajax-filters.php
        rest-api.php
        js/
        workcity-ajax.js
        workcity-client-projects.php


##  Installation & Setup
    1. Copy to WordPress plugins folder

        Place the `workcity-client-projects` folder in:
        wp-content/plugins/
        
    2. Activate the plugin
        - Go to **WordPress Admin → Plugins**  
        - Activate **Workcity Client Projects**

    3. Add the shortcode
        Add `[workcity_projects]` to any page or post to display projects.

##  REST API Examples
    - All projects:  
        GET /wp-json/workcity/v1/projects
        
    - Filtered by status:  
        GET /wp-json/workcity/v1/projects?status=completed
