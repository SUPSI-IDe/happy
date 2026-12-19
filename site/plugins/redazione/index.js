// I tipi di campo del plugin redazione (index.php) si disegnano nel pannello come quelli di Kirby da cui derivano
panel.plugin("happy/redazione", {
	fields: {
		mostra: { extends: "k-toggle-field" },
		"files-admin": { extends: "k-files-field" },
		"select-admin": { extends: "k-select-field" },
		"toggle-admin": { extends: "k-toggle-field" },
		"number-admin": { extends: "k-number-field" },
		"slug-admin": { extends: "k-slug-field" },
		"checkboxes-admin": { extends: "k-checkboxes-field" },
		"structure-admin": { extends: "k-structure-field" }
	}
});
