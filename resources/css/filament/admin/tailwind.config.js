import preset from '../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                'smart-dark': '#1e1e2d',
                'smart-card': '#2b2b40',
                'smart-accent': '#009ef7',
            }
        }
    }
}
