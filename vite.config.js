import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js',
                'resources/css/index.css','resources/js/index.js',
                'resources/css/register.css','resources/js/register.js',
                'resources/css/login.css','resources/js/login.js',
                'resources/css/requestdoc.css','resources/js/requestdoc.js',
                'resources/css/faq.css','resources/js/faq.js',
                'resources/css/home.css','resources/js/home.js',
                'resources/css/support.css','resources/js/support.js',
                'resources/css/history.css','resources/js/history.js',
                'resources/css/userprofile.css','resources/js/userprofile.js',
                'resources/css/usermenu.css','resources/js/usermenu.js',
                'resources/css/landingpage.css','resources/js/landingpage.js',

                'resources/css/admin/admin-login.css','resources/js/admin/admin-login.js',
                'resources/css/admin/admin-home.css','resources/js/admin/admin-home.js',
                'resources/css/admin/admin-users.css','resources/js/admin/admin-users.js',
                'resources/css/admin/admin-managers.css','resources/js/admin/admin-managers.js',
                'resources/css/admin/admin-requests.css','resources/js/admin/admin-requests.js',
                'resources/css/admin/admin-activity.css','resources/js/admin/admin-activity.js',
                'resources/css/admin/admin-document.css','resources/js/admin/admin-document.js',

                'resources/css/manager/manager-login.css','resources/js/manager/manager-login.js',
                'resources/css/manager/manager-home.css','resources/js/manager/manager-home.js',

                'resources/js/registrationform.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
