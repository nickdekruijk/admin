<?php

return [

    /*
    |--------------------------------------------------------------------------
    | adminpath
    |--------------------------------------------------------------------------
    | The url used to login. e.g. 'lp-admin' for www.domain.com/lp-admin
    */
    'adminpath' => 'admin',

    /*
    |--------------------------------------------------------------------------
    | logo
    |--------------------------------------------------------------------------
    | This html code is shown in the upper left corner
    */
    'logo' => '<i class="fa fa-first-order logo"></i>Admin',

    /*
    |--------------------------------------------------------------------------
    | logo_link
    |--------------------------------------------------------------------------
    | The logo should link to this url. Defaults to website root /
    */
    'logo_link' => '/',

    /*
    |--------------------------------------------------------------------------
    | logo_link_target
    |--------------------------------------------------------------------------
    | Target of the logo link. Default _blank (new window/tab)
    */
    'logo_link_target' => '_blank',

    /*
    |--------------------------------------------------------------------------
    | save_on_enter
    |--------------------------------------------------------------------------
    | Hitting enter key while inserting data in forms will submit/save
    */
    'save_on_enter' => true,

    /*
    |--------------------------------------------------------------------------
    | date_format
    |--------------------------------------------------------------------------
    | PHP date format used to show and enter date columns, e.g. 'd-m-Y' for
    | 13-12-2026. Dates are still stored as Y-m-d. Supports d, j, m, n, Y and y
    */
    'date_format' => 'Y-m-d',

    /*
    |--------------------------------------------------------------------------
    | auth_routes
    |--------------------------------------------------------------------------
    | Register authentication routes for login and logout. Disable these if you
    | want to use Laravels Auth::routes() or customize it yourself
    */
    'auth_routes' => true,

    /*
    |--------------------------------------------------------------------------
    | media_path
    |--------------------------------------------------------------------------
    | The path to store media uploads
    */
    'media_path' => public_path('media'),

    /*
    |--------------------------------------------------------------------------
    | media_url
    |--------------------------------------------------------------------------
    | Prefix this to url when using a media item in href or src attributes
    */
    'media_url' => '/media',

    /*
    |--------------------------------------------------------------------------
    | media_upload_limit
    |--------------------------------------------------------------------------
    | Maximum size of an uploaded file in megabytes
    | Still limited by php.ini upload_max_filesize and post_max_size
    */
    'media_upload_limit' => '128',

    /*
    |--------------------------------------------------------------------------
    | media_upload_incremental
    |--------------------------------------------------------------------------
    | If files are uploaded they will replace existing files with the same name
    | When set to true new uploads with the same name will have an incremental
    | value added to the filename, for example img_1.jpg, img_2.jpg, etc.
    */
    'media_upload_incremental' => false,

    /*
    |--------------------------------------------------------------------------
    | media_allowed_extensions
    |--------------------------------------------------------------------------
    | The following file extensions are allowed when uploading
    */
    'media_allowed_extensions' => ['png', 'jpg', 'jpeg', 'gif', 'svg', 'webp', 'zip', 'pdf', 'doc', 'docx', 'csv', 'xls', 'xlsx', 'pages', 'numbers', 'psd', 'ai', 'eps', 'mp4', 'mp3', 'mpg', 'm4a', 'ogg', 'sketch', 'json', 'rtf', 'md'],

    /*
    |--------------------------------------------------------------------------
    | tinymce_defaults
    |--------------------------------------------------------------------------
    | Default tinymce options for all modules, can be overruled per module
    */
    'tinymce_defaults' => [
        'version' => '5.10.4',
        'theme' => 'silver',
        'toolbar_sticky' => 'true',
        'toolbar_sticky_offset' => 40,
        'formats' => "
            {title: 'H2', block: 'h2', classes: 'h2'},
            {title: 'H3', block: 'h3', classes: 'h3'},
            {title: 'H4', block: 'h4', classes: 'h4'}
        ",
        // 'css' => '/css/tinymce.css',
        // 'link_class_list' => "
        //     {title: 'None', value: ''},
        //     {title: 'Button', value: 'button'},
        //     {title: 'Play Button', value: 'play-button'}
        // ",
        'plugins' => 'autoresize autolink link anchor image lists wordcount visualblocks code table paste',
        'toolbar' => 'code visualblocks | undo redo | styleselect | bold italic | bullist numlist outdent indent | link | image media table',
    ],

    /*
    |--------------------------------------------------------------------------
    | tinymce_config
    |--------------------------------------------------------------------------
    | You can set any tinymce configuration option here.
    */
    'tinymce_config' => '
        invalid_styles: {
            td: "width"
        },
    ',

    /*
    |--------------------------------------------------------------------------
    | modules
    |--------------------------------------------------------------------------
    | All editable models, dashboard, reports, etc. should be defined here.
    | The main navigation will be build with this too.
    | 'icon' should be a valid http://fontawesome.io/icons/ icon.
    */
    'modules' => [
        'dashboard' => [
            'view' => 'admin::dashboard',
            'icon' => 'fa-dashboard',
        ],
        'pages' => [
            'view' => 'admin::model',
            'icon' => 'fa-sitemap',
            'title' => 'Website pages', # If ommited defaults to ucfirst(id)
            'title_nl' => 'Website pagina\'s',
            'button_new' => 'Create new page', # If ommited defaults to 'New'
            'treeview' => 'parent', # Show treeview, 'parent' column name within same model
            'expanded' => 3, # Open treeview upto this depth (default all)
            'sub_navigation' => 'title', # Column to show in subnavigation, only used with treeview and only items with parent 0 or null with children will be shown
            'sub_showall' => true, # When sub_navigation is shown a 'Show all' menu item is added first
            'index' => 'title,date,head,slug,home,menuitem',
            // 'select' => 'id,parent,sort,active,title,date,head,slug,home,menuitem', # Only fetch these columns for the listview (default all). Include id, the index columns, the treeview and active columns, the foreign keys of 'with' and every column an accessor in the index needs
            'model' => 'App\Models\Page',
            'orderBy' => 'sort',
            'sortable' => true,
            'active' => 'active',
            // 'tinymce' => [ # You can overrule the tinymce_defaults here
            //     'formats' => "{title: 'Intro', block: 'p', styles: {'font-size':'1.2em', 'margin-bottom':'30px', 'line-height':'1.5em'}} , {title: 'H2', block: 'h2'}",
            //     'css' => '/css/tinymce.css',
            //     'toolbar' => 'bold italic | link',
            // ],
            'columns' => [
                'active' => [
                    'default' => true,
                    'title_nl' => 'Actief',
                ],
                'menuitem' => [
                    'default' => true,
                    'index_title' => 'Menu',
                    'index_title_nl' => 'Menu',
                    'title' => 'Show in navigation menu',
                    'title_nl' => 'Toon in navigatie menu',
                ],
                'home' => [
                    'index_title' => 'Home',
                    'index_title_nl' => 'Home',
                    'title' => 'Show on homepage',
                    'title_nl' => 'Toon op homepage',
                ],
                'title' => [
                    'validate' => 'required',
                    'title_nl' => 'Titel',
                ],
                'view' => [
                    'title' => 'View to load (template)',
                    'title_nl' => 'Gebruik template',
                ],
                'head' => [
                    'title_nl' => 'Kop',
                ],
                'html_title' => [
                    'title' => 'HTML Title (for SEO)',
                    'title_nl' => 'HTML Titel (voor SEO)',
                ],
                'slug' => [
                    'placeholder' => 'the url slug, is added to the page url',
                    'placeholder_nl' => 'Unieke \'slug\'',
                ],
                'description' => [
                    'title_nl' => 'Omschrijving',
                    'type' => 'text',
                ],
                'date' => [
                    'validate' => 'nullable|date',
                    'title_nl' => 'Datum',
                ],
                // 'video_id' => [
                //     'placeholder' => 'Youtube: id directy after https://www.youtube.com/watch?v= Vimeo: id directly after https://vimeo.com/',
                //     'placeholder_nl' => 'Youtube: id direct na https://www.youtube.com/watch?v= Vimeo: id direct na https://vimeo.com/',
                // ],
                'images' => [
                    'title_nl' => 'Afbeeldingen',
                    'type' => 'images',
                ],
                'background' => [
                    'title_nl' => 'Achtergrond',
                    'type' => 'image',
                ],
                'body' => [
                    'title_nl' => 'Inhoud',
                    'type' => 'tinymce',
                ],
            ],
        ],
        'media' => [
            'view' => 'admin::media',
            'icon' => 'fa-picture-o',
            'expanded' => 3, # Open folders upto this depth (default all)
            'maxUploadSize' => '12', # Maximum size of an uploaded file in megabytes, still limited by php.ini upload_max_filesize and post_max_size
            'folder' => 'media',     # Base folder to store uploaded files. Will be public_path(this)
            'hidden' => [            # Hide certain folders
                'resized',
            ]

        ],
        'reports' => [
            'view' => 'admin::reports',
            'icon' => 'fa-print',
            'title_nl' => 'Rapporten',
            'disabled' => false,
            'queries' => [
                'All pages' => 'SELECT * FROM pages',
                // 'Admin user' => 'SELECT id,name,email,created_at,updated_at,admin_role FROM users WHERE admin_role NOT NULL',
                'Settings' => 'SELECT * FROM settings',
            ],
        ],
        'users' => [
            'view' => 'admin::model',
            'icon' => 'fa-users',
            'title_nl' => 'Gebruikers',
            'model' => 'App\Models\User',
            'index' => 'email,name,admin_role',
            'orderBy' => 'created_at',
            'columns' => [
                'name' => [
                    'title_nl' => 'Naam',
                    'validate' => 'required',
                ],
                'email' => [
                    'title_nl' => 'E-mailadres',
                    'validate' => 'required|email|unique:users,email,#id#|required',
                ],
                'password' => [
                    'title_nl' => 'Wachtwoord',
                    'type' => 'password',
                    'validate' => 'required|min:8|confirmed',
                ],
                'admin_role' => [
                    'title_nl' => 'Toegangsrechten',
                    'type' => 'roles',
                    'validate' => 'required',
                ],
                // 'last_login' => [
                //     'title_nl' => 'Laatst ingelogd',
                //     'type' => 'datetime',
                //     'readonly' => true, # Shown in the form but never saved from it (string, number, date, datetime, select and text columns)
                // ],
            ],
        ],
        'settings' => [
            'view' => 'admin::model',
            'icon' => 'fa-cog',
            'title_nl' => 'Instellingen',
            'model' => 'NickDeKruijk\Settings\Setting',
            'index' => 'key,value,description',
            'new' => 'Add new setting',
            'new_nl' => 'Instelling toevoegen',
            'orderBy' => 'key',
            'columns' => [
                'key' => [
                    'title' => 'Setting',
                    'title_nl' => 'Instelling',
                    'validate' => 'unique:settings,key,#id#|required',
                ],
                'description' => [
                    'title_nl' => 'Omschrijving',
                ],
                'value' => [
                    'title_nl' => 'Waarde',
                    'type' => 'longtext',
                    'validate' => 'nullable',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | roles
    |--------------------------------------------------------------------------
    | The roles the users can be assigned to.
    | Must match 'modules' items (see above).
    | Make sure the User model has a column matching the 'role_column' value
    | The 'role_column' of a user determines if a user has access to Admin
    | The 'role_column_migration' enables or disables the included migration
    */
    'role_column' => 'admin_role',
    'role_column_migration' => true,
    'roles' => [
        'admin' => [
            'title' => 'Administrator',
            'title_nl' => 'Beheerder',
        ],
        'cms' => [
            'title' => 'Content manager',
            'title_nl' => 'Content bewerker',
            'permissions' => [
                'dashboard' => ['read'],
                'pages' => ['create', 'read', 'update', 'delete'],
                'media' => ['create', 'read', 'update', 'delete'],
                'settings' => ['read', 'update'],
                'reports' => ['read'],
            ],
        ],
        'demo' => [
            'title' => 'Demo user',
            'title_nl' => 'Demo gebruiker',
            'permissions' => [
                'dashboard' => ['read'],
                'pages' => ['read'],
                'media' => ['read'],
                'settings' => ['read'],
                'reports' => ['read'],
            ],
        ],
    ],

];
