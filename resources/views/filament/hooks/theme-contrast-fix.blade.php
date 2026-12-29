<style>
    /* Adaptasi Kontras Tinggi Otomatis untuk Mode Terang & Mode Gelap */
    html:not(.dark) .fi-header-heading,
    html:not(.dark) .fi-section-header-heading,
    html:not(.dark) .fi-ta-header-heading,
    html:not(.dark) .fi-wi-stats-overview-stat-value,
    html:not(.dark) .fi-logo,
    html:not(.dark) .fi-logo span:first-child {
        color: #0f172a !important; /* Teks hitam pekat / kontras tinggi di mode terang */
    }

    html:not(.dark) .fi-header-subheading,
    html:not(.dark) .fi-section-header-description,
    html:not(.dark) .fi-wi-stats-overview-stat-description,
    html:not(.dark) .fi-ta-text-description {
        color: #475569 !important; /* Teks abu-abu gelap tajam di mode terang */
    }

    html.dark .fi-header-heading,
    html.dark .fi-section-header-heading,
    html.dark .fi-ta-header-heading,
    html.dark .fi-wi-stats-overview-stat-value,
    html.dark .fi-logo,
    html.dark .fi-logo span:first-child {
        color: #ffffff !important; /* Teks putih jernih di mode gelap */
    }

    /* Pastikan kartu widget dan tabel memiliki kontras garis batas yang jelas di mode terang */
    html:not(.dark) .fi-section,
    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-ta-ctn {
        border-color: #e2e8f0 !important;
        box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.05), 0 1px 2px -1px rgb(0 0 0 / 0.05) !important;
    }
</style>
