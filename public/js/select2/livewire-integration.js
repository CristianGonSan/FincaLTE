class LivewireSelect2Builder {

    constructor(wireInstance = null) {
        this.select2Config = {
            theme: 'bootstrap4',
            language: 'es',
            width: '100%',
            placeholder: 'Seleccionar...',
            minimumInputLength: 1,
            allowClear: false,
        };

        this.internal = {
            $wire: wireInstance,
            live: false
        };
    }

    wire(wireInstance) {
        this.internal.$wire = wireInstance;
        return this;
    }

    selector(selector) {
        this.internal.selector = selector;
        return this;
    }

    wireModel(model) {
        this.internal.wireModel = model;
        return this;
    }

    live(live = true) {
        this.internal.live = live;
        return this;
    }

    appendConfig(config) {
        Object.assign(this.select2Config, config);
        return this;
    }

    build() {
        const { $wire, selector, wireModel, live } = this.internal;

        if (!$wire || !selector) {
            throw new Error('LivewireSelect2Builder: configuración incompleta');
        }

        const select2 = $(selector).select2(this.select2Config);

        if (wireModel) {
            select2.on('change', function () {
                $wire.set(wireModel, $(this).val(), live);
            });
        }

        return select2;
    }

}
