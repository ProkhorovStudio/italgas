const hostUrl = 'https://italgas.ru'
const hostUrlRegions = 'https://italgas.ru'

// Делаем функцию глобальной (доступной через window)

// Словарь для сопоставления названий регионов от ipinfo.io с русскими названиями
// Ключи - это названия регионов, которые возвращает ipinfo.io (обычно на английском)
// Значения - это точные названия регионов, как они используются в regions_data.php
const isoToRussianRegionMap = {
    // Основные регионы России (английские названия от ipinfo.io)
    "MOSCOW": "Москва",
    "MOSCOW OBLAST": "Московская область",
    "SAINT PETERSBURG": "Санкт-Петербург",
    "LENINGRAD OBLAST": "Ленинградская область",
    "TULA OBLAST": "Тульская область",
    "TULA": "Тульская область",
    "KALUGA OBLAST": "Калужская область",
    "KALUGA": "Калужская область",
    "RYAZAN OBLAST": "Рязанская область",
    "RYAZAN": "Рязанская область",
    "VLADIMIR OBLAST": "Владимирская область",
    "VLADIMIR": "Владимирская область",
    "YAROSLAVL OBLAST": "Ярославская область",
    "YAROSLAVL": "Ярославская область",
    "IVANOVO OBLAST": "Ивановская область",
    "IVANOVO": "Ивановская область",
    "KOSTROMA OBLAST": "Костромская область",
    "KOSTROMA": "Костромская область",
    "TVER OBLAST": "Тверская область",
    "TVER": "Тверская область",
    "SMOLENSK OBLAST": "Смоленская область",
    "SMOLENSK": "Смоленская область",
    "BRYANSK OBLAST": "Брянская область",
    "BRYANSK": "Брянская область",
    "ORYOL OBLAST": "Орловская область",
    "ORYOL": "Орловская область",
    "OREL OBLAST": "Орловская область",
    "OREL": "Орловская область",
    "KURSK OBLAST": "Курская область",
    "KURSK": "Курская область",
    "BELGOROD OBLAST": "Белгородская область",
    "BELGOROD": "Белгородская область",
    "VORONEZH OBLAST": "Воронежская область",
    "VORONEZH": "Воронежская область",
    "LIPETSK OBLAST": "Липецкая область",
    "LIPETSK": "Липецкая область",
    "TAMBOV OBLAST": "Тамбовская область",
    "TAMBOV": "Тамбовская область",

    // Поволжье
    "VOLGOGRAD OBLAST": "Волгоградская область",
    "VOLGOGRAD": "Волгоградская область",
    "ROSTOV OBLAST": "Ростовская область",
    "ROSTOV": "Ростовская область",
    "KRASNODAR KRAI": "Краснодарский край",
    "KRASNODAR": "Краснодарский край",
    "STAVROPOL KRAI": "Ставропольский край",
    "STAVROPOL": "Ставропольский край",
    "ASTRAKHAN OBLAST": "Астраханская область",
    "ASTRAKHAN": "Астраханская область",
    "SARATOV OBLAST": "Саратовская область",
    "SARATOV": "Саратовская область",
    "SAMARA OBLAST": "Самарская область",
    "SAMARA": "Самарская область",
    "PENZA OBLAST": "Пензенская область",
    "PENZA": "Пензенская область",
    "ULYANOVSK OBLAST": "Ульяновская область",
    "ULYANOVSK": "Ульяновская область",

    // Урал и Сибирь
    "SVERDLOVSK OBLAST": "Свердловская область",
    "SVERDLOVSK": "Свердловская область",
    "CHELYABINSK OBLAST": "Челябинская область",
    "CHELYABINSK": "Челябинская область",
    "PERM KRAI": "Пермский край",
    "PERM": "Пермский край",
    "BASHKORTOSTAN": "Республика Башкортостан",
    "TATARSTAN": "Республика Татарстан",
    "UDMURTIA": "Удмуртская Республика",
    "UDMURT REPUBLIC": "Удмуртская Республика",
    "CHUVASHIA": "Чувашская Республика",
    "CHUVASH REPUBLIC": "Чувашская Республика",
    "MARI EL": "Республика Марий Эл",
    "MORDOVIA": "Республика Мордовия",
    "KOMI": "Республика Коми",
    "KIROV OBLAST": "Кировская область",
    "KIROV": "Кировская область",

    // Сибирь и Дальний Восток
    "NOVOSIBIRSK OBLAST": "Новосибирская область",
    "NOVOSIBIRSK": "Новосибирская область",
    "OMSK OBLAST": "Омская область",
    "OMSK": "Омская область",
    "TOMSK OBLAST": "Томская область",
    "TOMSK": "Томская область",
    "KEMEROVO OBLAST": "Кемеровская область",
    "KEMEROVO": "Кемеровская область",
    "ALTAI KRAI": "Алтайский край",
    "ALTAI": "Алтайский край",
    "KRASNOYARSK KRAI": "Красноярский край",
    "KRASNOYARSK": "Красноярский край",
    "IRKUTSK OBLAST": "Иркутская область",
    "IRKUTSK": "Иркутская область",

    // Дальний Восток
    "PRIMORSKY KRAI": "Приморский край",
    "PRIMORSKY": "Приморский край",
    "KHABAROVSK KRAI": "Хабаровский край",
    "KHABAROVSK": "Хабаровский край",
    "SAKHALIN OBLAST": "Сахалинская область",
    "SAKHALIN": "Сахалинская область",
    "KAMCHATKA KRAI": "Камчатский край",
    "KAMCHATKA": "Камчатский край",

    // Северо-Запад
    "ARKHANGELSK OBLAST": "Архангельская область",
    "ARKHANGELSK": "Архангельская область",
    "VOLOGDA OBLAST": "Вологодская область",
    "VOLOGDA": "Вологодская область",
    "NOVGOROD OBLAST": "Новгородская область",
    "NOVGOROD": "Новгородская область",
    "PSKOV OBLAST": "Псковская область",
    "PSKOV": "Псковская область",
    "MURMANSK OBLAST": "Мурманская область",
    "MURMANSK": "Мурманская область",
    "KALININGRAD OBLAST": "Калининградская область",
    "KALININGRAD": "Калининградская область",

    // Дополнительные варианты написания и сокращения
    "MOSCOW CITY": "Москва",
    "SPB": "Санкт-Петербург",
    "PETERSBURG": "Санкт-Петербург",
    "ST. PETERSBURG": "Санкт-Петербург"
};

window.autoGasCalculator = function () {
    return {
        // Данные о выбранном автомобиле
        selectedVehicle: 'M1-4',
        injectionType: 'mpi',
        directInjectionGasolineShare: 0.15,
        mileages: {
            'M1-4': 40000,
            'M1-6-8': 50000,
            'N1': 60000,
            'N2': 180000,
            'N3': 180000
        },

        // Данные о ценах на топливо (базовые/редактируемые пользователем)
        gasolinePrice: 52.00, // цена на бензин
        dieselPrice: 60.00,   // цена на дизель
        propanePrice: 30.00,  // цена на пропан
        methanePrice: 28.50,  // цена на метан

        // Статус загрузки цен на топливо
        isLoadingFuelPrices: false,

        // Новые состояния для чекбоксов скидок и субсидий
        applyGgmtRosneftDiscount: false,
        applyKpgSubsidy: false,
        applyCleanEconomyDiscount: false,
        applyGazoilDiscount: false,

        // Состояния для управления видимостью модальных окон
        showGgmtModal: false,
        showKpgSubsidyModal: false,
        showCleanEconomyModal: false,
        showGazoilModal: false,

        // Кастомный расход топлива (пользовательский ввод)
        customConsumption: null,

        // Процент лизинга
        leasingPercentage: 70,

        // Базовый расход топлива (л/100км или м³/100км)
        baseConsumption: {
            'M1-4': {gasoline: 10.0},
            'M1-6-8': {gasoline: 15.0},
            'N1': {gasoline: 14.0},
            'N2': {diesel: 34.0},
            'N3': {diesel: 34.0}
        },

        // Коэффициенты расхода газа
        gasConsumptionFactors: {
            propane: 1.2,
            methane: 1.0 // Для метана расход берется 1 к 1 к бензину/дизелю по объему/энергии
        },

        // Базовая стоимость установки ГБО (до субсидий)
        baseInstallationCosts: {
            'propane': {
                'M1-4': 65000,
                'M1-6-8': 95000,
                'N1': 85000
            },
            'methane': {
                'M1-4': 120000,
                'M1-6-8': 140000,
                'N1': 150000
            },
            'gas-diesel': {
                'N2': 850000,
                'N3': 975000
            }
        },
        directInjectionInstallationCosts: {
            'propane': {
                'M1-4': 130000,
                'M1-6-8': 155000
            },
            'methane': {
                'M1-4': 160000,
                'M1-6-8': 185000
            }
        },

        // Лимиты субсидий на установку метанового ГБО
        subsidyLimits: {
            individual: {'M1-4': 94000, 'M1-6-8': 108000, 'N1': 150000, 'N2': 420000, 'N3': 600000},
            'small-business': {'M1-4': 94000, 'M1-6-8': 108000, 'N1': 150000, 'N2': 420000, 'N3': 600000},
            'large-business': {'M1-4': 47000, 'M1-6-8': 54000, 'N1': 75000, 'N2': 210000, 'N3': 300000} // Лимиты как для малого/среднего
        },

        // Лимиты льготного лизинга (применимо только к КПГ и только для ЮЛ/ИП)
        leasingLimits: {
            'M1-4': 50000,
            'M1-6-8': 50000,
            'N1': 50000,
            'N2': 300000,
            'N3': 300000
        },

        // Выбранный регион и статус владельца
        selectedRegion: 'Тульская область', // Начальное значение
        ownerStatus: 'individual',

        // Выбранный тип газа
        gasType: 'methane', // Изначально выбран метан
        customMileage: null, // Пользовательский годовой пробег

        // Инициализация компонента
        async init() {
            try {
                // 1. Сначала загружаем данные о регионах (это асинхронная операция)
                await this.loadRegionsData(); // loadRegionsData возвращает Promise
                console.log("Данные о регионах загружены. Список доступных регионов:", this.regions);

                // 2. Затем пытаемся определить и установить регион пользователя (тоже асинхронно)
                await this.fetchAndSetUserRegion();
                // this.selectedRegion теперь либо определен по IP, либо остался значением по умолчанию

                // 3. Вызываем остальные методы инициализации, которые зависят от selectedRegion
                this.updateDefaultConsumption();
                // updateFuelPrices должен вызываться ПОСЛЕ того, как selectedRegion окончательно определен
                this.updateFuelPrices();
                this.customMileage = this.mileages[this.selectedVehicle] ?? 40000; // Инициализация пользовательского пробега
                this.logCalculationDetails();
                console.log('Итоговый выбранный регион после успешной инициализации:', this.selectedRegion);

            } catch (error) {
                console.error("Критическая ошибка во время инициализации калькулятора:", error);
                // В случае критической ошибки (например, не удалось загрузить regions_data.php),
                // можно попытаться инициализировать с абсолютными значениями по умолчанию,
                // но this.loadRegionsData() уже имеет свою обработку ошибок и создает дефолтный store.
                // Убедимся, что selectedRegion имеет значение по умолчанию, если что-то пошло не так на верхнем уровне.
                if (!this.regions.includes(this.selectedRegion)) { // Если текущий selectedRegion не валиден
                    this.selectedRegion = 'Тульская область'; // Устанавливаем жесткий дефолт
                    console.warn("Установлен жесткий регион по умолчанию из-за ошибки инициализации:", this.selectedRegion);
                }
                this.updateDefaultConsumption();
                this.updateFuelPrices(); // Все равно попытаться загрузить цены для дефолтного региона
                this.customMileage = this.mileages[this.selectedVehicle] ?? 40000; // Инициализация пользовательского пробега
                this.logCalculationDetails();
                console.log('Итоговый выбранный регион после ошибки инициализации:', this.selectedRegion);
            }
        },

        // Загрузка данных о регионах из JSON-файла
        loadRegionsData() {
            return new Promise((resolve, reject) => {
                fetch(hostUrlRegions + '/gascalc/regions_data.php')
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP error! status: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        // Сохраняем данные в Alpine.store для доступа через геттеры
                        Alpine.store('regionDiscountData', data);
                        resolve(data);
                    })
                    .catch(error => {
                        console.error('Ошибка загрузки данных о регионах:', error);
                        // Создаем пустой объект с одним регионом на случай ошибки
                        Alpine.store('regionDiscountData', {
                            'Тульская область': {
                                'ГГМТ': 0.2,
                                'Субсидия': ' +',
                                'ГАЗОЙЛ': null,
                                'ГЭС': null
                            }
                        });
                        reject(error);
                    });
            });
        },

        // Новая функция для определения региона пользователя через ipinfo.io
        async fetchAndSetUserRegion() {
            console.log('Попытка определения региона пользователя через ipinfo.io...');
            try {
                // Одностадийный запрос к ipinfo.io (HTTPS поддерживается)
                console.log('Запрос геолокации к ipinfo.io...');
                const response = await fetch('https://ipinfo.io/json');
                if (!response.ok) {
                    throw new Error(`Ошибка получения геолокации с ipinfo.io: ${response.status} ${response.statusText}`);
                }
                const data = await response.json();
                console.log('Полный ответ от ipinfo.io:', JSON.stringify(data, null, 2));

                if (data.country === 'RU' && data.region && data.region.trim() !== '') {
                    const userRegionName = data.region.trim();
                    console.log('Название региона от ipinfo.io:', userRegionName, 'для IP:', data.ip);
                    const russianRegionName = this.mapRegionFromIpinfo(userRegionName);

                    if (russianRegionName && this.regions.includes(russianRegionName)) {
                        this.selectedRegion = russianRegionName;
                        console.log('Регион пользователя определен и установлен:', this.selectedRegion);
                    } else {
                        console.warn('Определенный регион "', userRegionName, '" -> "', russianRegionName, '" не найден в списке доступных регионов (', this.regions.join(', '), '). Используется регион по умолчанию.');
                    }
                } else {
                    console.warn('Геолокация с ipinfo.io успешна, но страна не RU или регион не получен. Ответ API:', data);
                }
            } catch (error) {
                console.error('Ошибка при определении региона пользователя через ipinfo.io:', error);
                // this.selectedRegion остается значением по умолчанию
            }
        },

        // Методы
        selectVehicle(vehicle) {
            this.selectedVehicle = vehicle;
            this.customMileage = this.mileages[this.selectedVehicle] ?? 40000;
            if (!this.isDirectInjectionApplicable) {
                this.injectionType = 'mpi';
            }
            if (!this.canUsePropane() && this.gasType === 'propane') {
                this.gasType = 'methane';
            }
            this.updateDefaultConsumption();
            this.adjustLeasingPercentage();
            this.logCalculationDetails();
        },

        selectInjectionType(type) {
            if (type === 'direct' && !this.isDirectInjectionApplicable) {
                return;
            }
            this.injectionType = type;
            this.logCalculationDetails();
        },

        selectGasType(type) {
            if (type === 'propane' && !this.canUsePropane()) {
                return; // Не позволяем выбрать пропан для N2, N3
            }
            this.gasType = type;
            this.updateDefaultConsumption();
            this.logCalculationDetails(); // Логируем после изменения типа газа
        },

        canUsePropane() {
            return !['N2', 'N3'].includes(this.selectedVehicle);
        },

        get isDirectInjectionApplicable() {
            return ['M1-4', 'M1-6-8'].includes(this.selectedVehicle);
        },

        get isDirectInjectionActive() {
            return this.isDirectInjectionApplicable && this.injectionType === 'direct';
        },

        get effectiveInjectionType() {
            return this.isDirectInjectionActive ? 'direct' : 'mpi';
        },

        // Обновление значения расхода по умолчанию в поле ввода
        updateDefaultConsumption() {
            // Сначала определяем базовый расход для текущего авто (бензин/дизель)
            const baseFuelCons = this.baseFuelConsumption;

            if (this.gasType === 'propane' || this.gasType === 'methane') {
                // Если выбран газ, рассчитываем его расход на основе базового и коэффициента
                this.customConsumption = this.calculatedGasConsumption;
            } else {
                // Если газ не выбран (теоретически невозможно по текущей логике, но на всякий случай)
                // или если нужно показать расход бензина/дизеля по умолчанию
                this.customConsumption = baseFuelCons;
            }
            // Округляем до одного знака после запятой для отображения
            if (this.customConsumption !== null) {
                this.customConsumption = parseFloat(this.customConsumption.toFixed(1));
            }

            // Обновляем расчеты
            this.logCalculationDetails();
        },

        // Загрузка цен на топливо (бензин/дизель)
        updateFuelPrices() {
            // Устанавливаем статус загрузки
            this.isLoadingFuelPrices = true;

            // Формируем URL с параметром региона
            const url = `${hostUrl}/gascalc/region_fuel_parser.php?region=${encodeURIComponent(this.selectedRegion)}`;

            // Делаем запрос к API
            fetch(url)
                .then(response => {
                    if (!response.ok) {
                        throw new Error(`HTTP error! status: ${response.status}`);
                    }
                    return response.json();
                })
                .then(data => {
                    // Сбрасываем статус загрузки
                    this.isLoadingFuelPrices = false;

                    if (!data.error && data.prices) {
                        // Обновляем цены, если они пришли из API
                        this.gasolinePrice = data.prices["АИ-95"] || this.gasolinePrice;
                        this.dieselPrice = data.prices["ДТ"] || this.dieselPrice;

                        // Также обновляем цены на газ, если они доступны
                        if (data.prices["Газ"]) {
                            this.propanePrice = data.prices["Газ"] || this.propanePrice;
                        }

                        console.log(`Цены на топливо для региона ${data.region} загружены`);
                        this.logCalculationDetails(); // Логируем после обновления цен
                    } else {
                        console.error('Ошибка API при получении цен:', data.error || 'Неизвестная ошибка');
                    }
                })
                .catch(error => {
                    // Сбрасываем статус загрузки
                    this.isLoadingFuelPrices = false;
                    console.error('Сетевая ошибка при получении цен на топливо:', error);
                    // Используем значения по умолчанию, если fetch не удался
                });
        },

        // Получение данных о текущем регионе из Alpine.store
        get currentRegionData() {
            const regionStore = Alpine.store('regionDiscountData');
            if (!regionStore) {
                // console.warn("Данные регионов еще не загружены");
                return {}; // Возвращаем пустой объект, если данных нет
            }
            // Обращаемся к корневому объекту по ключу-названию региона
            return regionStore[this.selectedRegion] || {};
        },

        // Получение списка регионов из Alpine.store
        get regions() {
            const regionStore = Alpine.store('regionDiscountData');
            if (!regionStore) {
                return ['Тульская область']; // Возвращаем дефолтное значение, пока не загружено
            }
            // Фильтруем ключ "Регионы" и сортируем остальные
            return Object.keys(regionStore)
                .filter(key => key !== 'Регионы')
                .sort((a, b) => a.localeCompare(b, 'ru'));
        },

        // Получение списка регионов для отображения (с указанием госсубсидии)
        get displayRegions() {
            const regionStore = Alpine.store('regionDiscountData');
            if (!regionStore) {
                return [{value: 'Тульская область', display: 'Тульская область'}];
            }

            return Object.keys(regionStore)
                .filter(key => key !== 'Регионы')
                .sort((a, b) => a.localeCompare(b, 'ru'))
                .map(regionName => {
                    // Проверяем наличие госсубсидии в регионе
                    const hasSubsidy = regionStore[regionName]?.['Субсидия'] === ' +';
                    const displayName = hasSubsidy ? `${regionName} + госсубсидия` : regionName;

                    return {
                        value: regionName,
                        display: displayName
                    };
                });
        },

        // Определение базового типа топлива (бензин/дизель)
        get baseFuelType() {
            return ['N2', 'N3'].includes(this.selectedVehicle) ? 'diesel' : 'gasoline';
        },

        // Получение базового расхода бензина/дизеля
        get baseFuelConsumption() {
            return this.baseConsumption[this.selectedVehicle]?.[this.baseFuelType] ?? 0;
        },

        // Расчетный расход газа (на основе базового расхода и коэффициента)
        get calculatedGasConsumption() {
            if (!this.gasType) return null; // Если газ не выбран
            const factor = this.gasConsumptionFactors[this.gasType] ?? 1.0;
            return this.baseFuelConsumption * factor;
        },

        // Эффективный расход топлива (для расчетов), учитывает ручной ввод
        get effectiveConsumption() {
            // Используем пользовательский ввод, если он валиден
            if (this.customConsumption !== null && !isNaN(parseFloat(this.customConsumption)) && parseFloat(this.customConsumption) > 0) {
                return parseFloat(this.customConsumption);
            }
            // Иначе используем расчетный расход газа или базовый расход бензина/дизеля
            return this.calculatedGasConsumption ?? this.baseFuelConsumption;
        },

        // Геттеры для определения доступности программ/субсидий
        get isGgmtDiscountAvailable() {
            return this.currentRegionData && typeof this.currentRegionData['ГГМТ'] === 'number' && this.currentRegionData['ГГМТ'] > 0;
        },
        get isKpgSubsidyAvailable() {
            return this.currentRegionData && this.currentRegionData['Субсидия'] === ' +';
        },
        get isCleanEconomyDiscountAvailable() {
            return this.currentRegionData && typeof this.currentRegionData['ГЭС'] === 'number' && this.currentRegionData['ГЭС'] > 0;
        },
        get isGazoilDiscountAvailable() {
            return this.currentRegionData && typeof this.currentRegionData['ГАЗОЙЛ'] === 'number' && this.currentRegionData['ГАЗОЙЛ'] > 0;
        },

        // Новые геттеры для эффективных цен с учетом выбранных скидок
        get effectiveMethanePrice() {
            let price = this.methanePrice;
            if (this.applyGgmtRosneftDiscount && this.isGgmtDiscountAvailable) {
                price = price * (1 - this.currentRegionData['ГГМТ']);
            }
            return price;
        },

        get effectivePropanePrice() {
            let price = this.propanePrice;
            // ПЕРЕПРОВЕРИТЬ СУММИРОВАНИЕ СКИДОК НА ПРОПАН! Уточнить бизнес-логику: последовательное применение или наложение на базовую цену?
            // Текущая реализация: последовательное применение скидок.
            if (this.applyCleanEconomyDiscount && this.isCleanEconomyDiscountAvailable) {
                price = price * (1 - this.currentRegionData['ГЭС']);
            }
            if (this.applyGazoilDiscount && this.isGazoilDiscountAvailable) {
                price = price * (1 - this.currentRegionData['ГАЗОЙЛ']);
            }
            return price;
        },

        // --- Геттеры/Сеттеры для полей ввода цен на газ (ОБНОВЛЕННЫЕ) ---

        get displayPropanePrice() {
            return parseFloat(this.effectivePropanePrice.toFixed(2));
        },
        set displayPropanePrice(value) {
            if (!this.isPropanePriceInputDisabled) {
                this.propanePrice = parseFloat(value) || 0;
                this.logCalculationDetails();
            }
        },

        get displayMethanePrice() {
            return parseFloat(this.effectiveMethanePrice.toFixed(2));
        },
        set displayMethanePrice(value) {
            if (!this.isMethanePriceInputDisabled) {
                this.methanePrice = parseFloat(value) || 0;
                this.logCalculationDetails();
            }
        },

        // Блокировка полей ввода цен на газ при включенных бонусах - ЗАМЕНЯЕТСЯ
        /* get isGasPriceInputDisabled() {
            return this.useBonusProgram;
        }, */

        // Новые геттеры для блокировки полей ввода цен
        get isMethanePriceInputDisabled() {
            return this.applyGgmtRosneftDiscount && this.isGgmtDiscountAvailable;
        },
        get isPropanePriceInputDisabled() {
            return (this.applyCleanEconomyDiscount && this.isCleanEconomyDiscountAvailable) ||
                (this.applyGazoilDiscount && this.isGazoilDiscountAvailable);
        },

        // Базовая стоимость установки (до субсидии)
        get installationCost() {
            if (this.isDirectInjectionActive) {
                return this.directInjectionInstallationCosts[this.gasType]?.[this.selectedVehicle] ?? 0;
            }
            let costKey = this.gasType;
            if (this.gasType === 'methane' && ['N2', 'N3'].includes(this.selectedVehicle)) {
                costKey = 'gas-diesel';
            }
            return this.baseInstallationCosts[costKey]?.[this.selectedVehicle] ?? 0;
        },

        // Есть ли субсидия в регионе
        get regionHasSubsidy() {
            // Проверяем значение "Субсидия" в данных региона
            return this.currentRegionData?.['Субсидия'] === ' +';
        },

        // Лимит субсидии для текущего статуса и авто
        get subsidyLimit() {
            return this.subsidyLimits[this.ownerStatus]?.[this.selectedVehicle] ?? 0;
        },

        // Проверка доступности льготного лизинга (только КПГ + только ЮЛ/ИП)
        get isLeasingAvailable() {
            return this.gasType === 'methane' &&
                (this.ownerStatus === 'small-business' || this.ownerStatus === 'large-business');
        },

        // Максимальная сумма лизинга для текущего автомобиля
        get maxLeasingAmount() {
            if (!this.isLeasingAvailable) return 0;
            return this.leasingLimits[this.selectedVehicle] ?? 0;
        },

        // Эффективная сумма в лизинг (с учетом лимитов)
        get effectiveLeasedAmount() {
            if (!this.isLeasingAvailable) return 0;
            const cost = this.effectiveInstallationCost;
            const requestedAmount = cost * (this.leasingPercentage / 100);
            const maxAmount = this.maxLeasingAmount;
            return Math.min(requestedAmount, maxAmount);
        },

        // Максимальный процент лизинга (на основе лимитов)
        get maxLeasingPercentage() {
            if (!this.isLeasingAvailable) return 0;
            const cost = this.effectiveInstallationCost;
            if (cost <= 0) return 100;
            const maxAmount = this.maxLeasingAmount;
            const maxPercentage = Math.min(100, Math.floor((maxAmount / cost) * 100));
            return maxPercentage;
        },

        // Рассчитанная сумма субсидии
        get subsidyAmount() {
            // Субсидия только на метан и если есть в регионе
            // И если выбран чекбокс applyKpgSubsidy
            if (this.gasType !== 'methane' || !this.applyKpgSubsidy || !this.isKpgSubsidyAvailable) {
                return 0;
            }
            // Определяем долю для расчета
            // Для физ.лиц и МСП - 2/3, для крупных предприятий - 1/3
            const fraction = (this.ownerStatus === 'individual' || this.ownerStatus === 'small-business') ? 2 / 3 : 1 / 3;
            // Считаем субсидию от базовой стоимости установки (для метана/газодизеля)
            const baseCost = this.installationCost; // Уже учитывает газодизель
            const calculatedSubsidy = baseCost * fraction;

            // Возвращаем меньшее из рассчитанной суммы и лимита, умноженное на 0.8
            // (так как 20% субсидии идет на администрирование)
            const fullSubsidy = Math.min(calculatedSubsidy, this.subsidyLimit);
            return fullSubsidy * 0.8;
        },

        // Эффективная стоимость установки (с учетом субсидии)
        get effectiveInstallationCost() {
            // Вычитаем субсидию из базовой стоимости
            return this.installationCost - this.subsidyAmount;
        },

        // Получение текущего пробега для выбранного автомобиля
        get currentMileage() {
            if (this.customMileage !== null && !isNaN(parseFloat(this.customMileage)) && parseFloat(this.customMileage) >= 0) {
                return parseFloat(this.customMileage);
            }
            return this.mileages[this.selectedVehicle] ?? 40000; // Используем 40000 или другое подходящее значение по умолчанию, если this.mileages[this.selectedVehicle] undefined
        },

        // Расчеты

        // Первоначальный платеж по лизингу
        get initialPayment() {
            if (!this.isLeasingAvailable) return this.effectiveInstallationCost;
            // Считаем от эффективной стоимости (после субсидии) минус эффективная сумма лизинга
            const cost = this.effectiveInstallationCost;
            return cost - this.effectiveLeasedAmount;
        },

        // Ежемесячный лизинговый платеж
        get monthlyLeasingPayment() {
            if (!this.isLeasingAvailable) return 0;
            const leasedAmount = this.effectiveLeasedAmount;
            // Формула из инструкции: (Сумма лизинга * 1.36) / 12
            return (leasedAmount * 1.21) / 12;
        },

        // Годовая стоимость базового топлива (бензин/дизель)
        get yearlyFuelCost() {
            const fuelPrice = this.baseFuelType === 'diesel' ? this.dieselPrice : this.gasolinePrice;
            // Используем пользовательский ввод расхода вместо базового, если он указан
            let fuelConsumption = this.baseFuelConsumption; // По умолчанию базовый расход

            // Проверяем, был ли введен кастомный расход пользователем
            if (this.customConsumption !== null && !isNaN(parseFloat(this.customConsumption)) && parseFloat(this.customConsumption) > 0) {
                fuelConsumption = parseFloat(this.customConsumption);
            }

            if (!fuelConsumption || !fuelPrice) return 0; // Проверка на нулевые значения

            return (this.currentMileage / 100) * fuelConsumption * fuelPrice;
        },

        // Годовая стоимость газа (пропан/метан/газодизель)
        get yearlyGasCost() {
            const mileage = this.currentMileage;

            // Определяем базовый расход (либо из настроек, либо из пользовательского ввода)
            let baseFuelConsumption = this.baseFuelConsumption;
            if (this.customConsumption !== null && !isNaN(parseFloat(this.customConsumption)) && parseFloat(this.customConsumption) > 0) {
                baseFuelConsumption = parseFloat(this.customConsumption);
            }

            // Газодизельный режим (N2/N3 + Метан)
            if (this.gasType === 'methane' && ['N2', 'N3'].includes(this.selectedVehicle)) {
                // Расход дизеля на 40% меньше чем обычно (т.е. 60% от обычного)
                const dieselConsumption = baseFuelConsumption * 0.6;
                const dieselPart = dieselConsumption * this.dieselPrice;

                // Расход газа (метана): расход дизеля * 1.2 * 0.4
                const methaneConsumption = baseFuelConsumption * 1.2 * 0.4;
                const methanePart = methaneConsumption * this.effectiveMethanePrice;

                return (mileage / 100) * (dieselPart + methanePart);
            }

            // Обычный режим (Пропан или Метан)
            const gasPrice = this.gasType === 'propane'
                ? this.effectivePropanePrice
                : this.effectiveMethanePrice;

            // Рассчитываем расход газа на основе базового расхода и коэффициента
            // Для метана коэффициент 1.0, для пропана 1.2
            const factor = this.gasType === 'propane' ? 1.2 : 1.0;
            const gasConsumption = baseFuelConsumption * factor;

            if (!gasConsumption || !gasPrice) return 0;

            const gasCost = (mileage / 100) * gasConsumption * gasPrice;
            if (!this.isDirectInjectionActive) {
                return gasCost;
            }

            const gasolineShare = this.directInjectionGasolineShare;
            return gasolineShare * this.yearlyFuelCost + (1 - gasolineShare) * gasCost;
        },

        // Годовая экономия
        get yearlySavings() {
            return this.yearlyFuelCost - this.yearlyGasCost;
        },

        // Срок окупаемости в месяцах
        get paybackPeriodMonths() {
            const savings = this.yearlySavings;
            if (savings <= 0) return Infinity; // Не окупается, если экономии нет или она отрицательная

            const monthlySavings = savings / 12;
            if (monthlySavings <= 0) return Infinity; // Доп. проверка

            if (!this.isLeasingAvailable) {
                // Если лизинг недоступен, окупаем полную стоимость установки
                const cost = this.effectiveInstallationCost;
                if (cost <= 0) return 0;
                return Math.ceil(cost / monthlySavings);
            }

            // Если лизинг доступен, окупаем эффективную сумму лизинга
            const leasedAmount = this.effectiveLeasedAmount;
            if (leasedAmount <= 0) {
                // Если ничего не взято в лизинг, окупаем полную стоимость
                const cost = this.effectiveInstallationCost;
                if (cost <= 0) return 0;
                return Math.ceil(cost / monthlySavings);
            }

            return Math.ceil(leasedAmount / monthlySavings);
        },

        // Окупаемость без учета лизинга (только полная стоимость установки)
        get paybackMonthsWithoutLeasing() {
            const savings = this.yearlySavings;
            if (savings <= 0) return Infinity;

            const monthlySavings = savings / 12;
            if (monthlySavings <= 0) return Infinity;

            const cost = this.effectiveInstallationCost;
            if (cost <= 0) return 0;

            return Math.ceil(cost / monthlySavings);
        },

        // Цена базового топлива для отображения
        get displayBaseFuelPrice() {
            return this.baseFuelType === 'diesel' ? this.dieselPrice : this.gasolinePrice;
        },

        // Название базового топлива
        get baseFuelName() {
            return this.baseFuelType === 'diesel' ? 'Дизель' : 'Бензин';
        },

        // Цена газа с учетом скидок для отображения
        get displayGasPrice() {
            return this.gasType === 'propane' ? this.effectivePropanePrice : this.effectiveMethanePrice;
        },

        // Название выбранного газа
        get gasName() {
            return this.gasType === 'propane' ? 'Пропан' : 'Метан';
        },

        // Сумма лизинговых платежей за 12 месяцев
        get totalLeasingPayments() {
            if (!this.isLeasingAvailable) return 0;
            return this.monthlyLeasingPayment * 12;
        },

        // Экономия за 5 лет
        get fiveYearSavings() {
            return this.yearlySavings * 5;
        },

        // Чистая выгода за 5 лет (экономия - первоначальный платеж - сумма лизинговых платежей)
        get netBenefitFiveYears() {
            return this.fiveYearSavings - this.initialPayment - this.totalLeasingPayments;
        },

        // --- Методы форматирования ---
        formatCurrency(value) {
            // Проверка на NaN или Infinity
            if (isNaN(value) || !isFinite(value)) {
                return "--- руб."; // Или другое обозначение ошибки/недоступности
            }
            return new Intl.NumberFormat('ru-RU', {
                maximumFractionDigits: 0
            }).format(value) + ' руб.';
        },

        // --- Стоимость установки ---
        displayEffectiveInstallationCost(value) {
            let result = this.formatCurrency(value);
            const methaneFromPrefix = this.gasType === 'methane' &&
                ['M1-4', 'M1-6-8', 'N1'].includes(this.selectedVehicle);
            const propaneN1 = this.gasType === 'propane' && this.selectedVehicle === 'N1';
            if (this.selectedVehicle === 'N3' || methaneFromPrefix || propaneN1) {
                result = 'от ' + result;
            }
            if (propaneN1) {
                result += ' (средняя цена с одним баллоном 130л.)';
            }

            return result;
        },

        formatPaybackPeriod(months) {
            if (months === Infinity || isNaN(months)) return 'Не окупается';
            if (months === 0) return 'Сразу'; // Если стоимость 0

            const years = Math.floor(months / 12);
            const remainingMonths = Math.round(months % 12); // Округляем оставшиеся месяцы

            let result = '';
            if (years > 0) {
                result += `${years} ${this.pluralize(years, 'год', 'года', 'лет')}`;
            }
            if (remainingMonths > 0) {
                if (result.length > 0) result += ' '; // Добавляем пробел, если есть годы
                result += `${remainingMonths} ${this.pluralize(remainingMonths, 'мес.', 'мес.', 'мес.')}`; // Используем "мес." для единообразия
            }

            return result || 'Менее 1 мес.'; // Если результат пустой (очень быстрая окупаемость)
        },

        pluralize(count, one, few, many) {
            const mod10 = count % 10;
            const mod100 = count % 100;

            if (mod100 >= 11 && mod100 <= 19) {
                return many;
            }
            if (mod10 === 1) {
                return one;
            }
            if (mod10 >= 2 && mod10 <= 4) {
                return few;
            }
            return many;
        },

        // Метод для детального логирования всех расчетов
        logCalculationDetails() {
            console.group('🔢 Детали расчета ГБО калькулятора');

            // Базовая информация
            console.group('📊 Основная информация');
            console.log(`Выбранный автомобиль: ${this.selectedVehicle}`);
            console.log(`Тип впрыска: ${this.isDirectInjectionActive ? 'прямой' : 'распределённый'}`);
            console.log(`Тип газа: ${this.gasType}`);
            console.log(`Регион: ${this.selectedRegion}`);
            console.log(`Статус владельца: ${this.ownerStatus}`);
            console.log(`Годовой пробег: ${this.currentMileage} км`);
            console.log(`Использование бонусных программ: ${this.applyGgmtRosneftDiscount ? 'Да' : 'Нет'}`);
            console.log(`Процент лизинга: ${this.leasingPercentage}%`);
            console.groupEnd();

            // Цены на топливо и расход
            console.group('⛽ Цены на топливо и расход');
            console.log(`Цена бензина: ${this.gasolinePrice.toFixed(2)} ₽/л`);
            console.log(`Цена дизеля: ${this.dieselPrice.toFixed(2)} ₽/л`);
            console.log(`Цена пропана (базовая): ${this.propanePrice.toFixed(2)} ₽/л`);
            console.log(`Цена метана (базовая): ${this.methanePrice.toFixed(2)} ₽/м³`);

            // Скидки
            if (this.applyGgmtRosneftDiscount && this.isGgmtDiscountAvailable) {
                const methaneDiscountValue = this.methanePrice * this.currentRegionData['ГГМТ'];
                console.log(`Применена скидка ГГМТ/Роснефть на метан: ${(this.currentRegionData['ГГМТ'] * 100).toFixed(0)}% (${methaneDiscountValue.toFixed(2)} ₽). Цена со скидкой: ${this.effectiveMethanePrice.toFixed(2)} ₽/м³`);
            }
            if (this.applyCleanEconomyDiscount && this.isCleanEconomyDiscountAvailable) {
                const cleanEconomyDiscountValue = this.propanePrice * (1 - (1 - this.currentRegionData['ГЭС'])); // Показываем абсолютную скидку
                console.log(`Применена скидка Чистая Экономия на пропан: ${(this.currentRegionData['ГЭС'] * 100).toFixed(0)}% . Цена после этой скидки: ${(this.propanePrice * (1 - this.currentRegionData['ГЭС'])).toFixed(2)} ₽/л`);
            }
            if (this.applyGazoilDiscount && this.isGazoilDiscountAvailable) {
                // Если Чистая Экономия тоже применена, Газойл применяется к уже сниженной цене
                let priceBeforeGazoil = this.propanePrice;
                if (this.applyCleanEconomyDiscount && this.isCleanEconomyDiscountAvailable) {
                    priceBeforeGazoil = priceBeforeGazoil * (1 - this.currentRegionData['ГЭС']);
                }
                const gazoilDiscountValue = priceBeforeGazoil * this.currentRegionData['ГАЗОЙЛ'];
                console.log(`Применена скидка Газойл на пропан: ${(this.currentRegionData['ГАЗОЙЛ'] * 100).toFixed(0)}%. Цена после этой скидки (и возможно Чистой Экономии): ${this.effectivePropanePrice.toFixed(2)} ₽/л`);
            }
            // Отображение итоговых цен дисплея, если они отличаются от базовых из-за скидок
            if (this.effectiveMethanePrice !== this.methanePrice) {
                console.log(`Итоговая цена метана для отображения (displayMethanePrice): ${this.displayMethanePrice.toFixed(2)} ₽/м³`);
            }
            if (this.effectivePropanePrice !== this.propanePrice) {
                console.log(`Итоговая цена пропана для отображения (displayPropanePrice): ${this.displayPropanePrice.toFixed(2)} ₽/л`);
            }

            // Определяем базовый расход (либо из настроек, либо из пользовательского ввода)
            let baseFuelConsumption = this.baseFuelConsumption;
            if (this.customConsumption !== null && !isNaN(parseFloat(this.customConsumption)) && parseFloat(this.customConsumption) > 0) {
                baseFuelConsumption = parseFloat(this.customConsumption);
            }

            console.log(`Базовый тип топлива: ${this.baseFuelType === 'gasoline' ? 'Бензин' : 'Дизель'}`);
            console.log(`Стандартный расход (${this.baseFuelType === 'gasoline' ? 'бензин' : 'дизель'}): ${this.baseFuelConsumption.toFixed(1)} л/100км`);
            console.log(`Введенный пользователем расход: ${this.customConsumption !== null ? this.customConsumption.toFixed(1) : "не указан"} л/100км`);
            console.log(`Используемый базовый расход: ${baseFuelConsumption.toFixed(1)} л/100км`);

            // Детали расчета в зависимости от режима
            if (this.gasType === 'methane' && ['N2', 'N3'].includes(this.selectedVehicle)) {
                console.group('🚚 Режим газодизель (N2/N3 + Метан)');
                // Расход дизеля на 40% меньше чем обычно (т.е. 60% от обычного)
                const dieselConsumption = baseFuelConsumption * 0.6;
                console.log(`Расход дизеля (на 40% меньше): ${dieselConsumption.toFixed(1)} л/100км (${baseFuelConsumption.toFixed(1)} * 0.6)`);

                // Расход газа (метана): расход дизеля * 1.2 * 0.4
                const methaneConsumption = baseFuelConsumption * 1.2 * 0.4;
                console.log(`Расход метана: ${methaneConsumption.toFixed(1)} м³/100км (${baseFuelConsumption.toFixed(1)} * 1.2 * 0.4)`);

                const dieselCost = dieselConsumption * this.dieselPrice;
                const methaneCost = methaneConsumption * this.effectiveMethanePrice;
                console.log(`Стоимость дизеля на 100 км: ${dieselCost.toFixed(2)} ₽ (${dieselConsumption.toFixed(1)} * ${this.dieselPrice.toFixed(2)})`);
                console.log(`Стоимость метана на 100 км: ${methaneCost.toFixed(2)} ₽ (${methaneConsumption.toFixed(1)} * ${this.effectiveMethanePrice.toFixed(2)})`);
                console.log(`Общая стоимость на 100 км: ${(dieselCost + methaneCost).toFixed(2)} ₽`);
                console.groupEnd();
            } else {
                const factor = this.gasType === 'propane' ? 1.2 : 1.0;
                const gasConsumption = baseFuelConsumption * factor;
                console.log(`Коэффициент для ${this.gasType === 'propane' ? 'пропана' : 'метана'}: ${factor.toFixed(1)}`);
                console.log(`Расчетный расход газа: ${gasConsumption.toFixed(1)} ${this.gasType === 'propane' ? 'л' : 'м³'}/100км (${baseFuelConsumption.toFixed(1)} * ${factor.toFixed(1)})`);
            }
            console.groupEnd();

            // Затраты и экономия
            console.group('💰 Затраты и экономия');

            // Затраты на 100 км
            let baseFuelCostPer100km;

            if (this.baseFuelType === 'diesel') {
                baseFuelCostPer100km = baseFuelConsumption * this.dieselPrice;
                console.log(`Затраты на дизель на 100 км: ${baseFuelCostPer100km.toFixed(2)} ₽ (${baseFuelConsumption.toFixed(1)} * ${this.dieselPrice.toFixed(2)})`);
            } else {
                baseFuelCostPer100km = baseFuelConsumption * this.gasolinePrice;
                console.log(`Затраты на бензин на 100 км: ${baseFuelCostPer100km.toFixed(2)} ₽ (${baseFuelConsumption.toFixed(1)} * ${this.gasolinePrice.toFixed(2)})`);
            }

            let gasCostPer100km;

            if (this.gasType === 'methane' && ['N2', 'N3'].includes(this.selectedVehicle)) {
                // Газодизель
                const dieselConsumption = baseFuelConsumption * 0.6;
                const methaneConsumption = baseFuelConsumption * 1.2 * 0.4;

                const dieselCost = dieselConsumption * this.dieselPrice;
                const methaneCost = methaneConsumption * this.effectiveMethanePrice;

                gasCostPer100km = dieselCost + methaneCost;
                console.log(`Затраты на газодизель на 100 км: ${gasCostPer100km.toFixed(2)} ₽ (дизель ${dieselCost.toFixed(2)} + метан ${methaneCost.toFixed(2)})`);
            } else {
                // Обычный режим
                const factor = this.gasType === 'propane' ? 1.2 : 1.0;
                const gasConsumption = baseFuelConsumption * factor;
                const gasPrice = this.gasType === 'propane' ? this.effectivePropanePrice : this.effectiveMethanePrice;

                gasCostPer100km = gasConsumption * gasPrice;
                console.log(`Затраты на ${this.gasType === 'propane' ? 'пропан' : 'метан'} на 100 км: ${gasCostPer100km.toFixed(2)} ₽ (${gasConsumption.toFixed(1)} * ${gasPrice.toFixed(2)})`);
            }

            const savingsPer100km = baseFuelCostPer100km - gasCostPer100km;

            console.log(`Экономия на 100 км: ${savingsPer100km.toFixed(2)} ₽`);
            console.log(`Годовая стоимость ${this.baseFuelType === 'gasoline' ? 'бензина' : 'дизеля'}: ${this.yearlyFuelCost.toFixed(2)} ₽`);
            console.log(`Годовая стоимость газа: ${this.yearlyGasCost.toFixed(2)} ₽`);
            console.log(`Годовая экономия: ${this.yearlySavings.toFixed(2)} ₽`);

            // Окупаемость в км
            const paybackKilometers = this.effectiveInstallationCost / (savingsPer100km / 100);
            console.log(`Окупаемость в км: ${isFinite(paybackKilometers) ? Math.ceil(paybackKilometers).toLocaleString('ru-RU') : 'Не окупается'}`);
            console.log(`Окупаемость в месяцах: ${this.formatPaybackPeriod(this.paybackPeriodMonths)}`);
            console.groupEnd();

            // Установка и субсидии
            console.group('🔧 Установка и субсидии');
            console.log(`Базовая стоимость установки: ${this.installationCost.toLocaleString('ru-RU')} ₽`);
            console.log(`Наличие субсидии в регионе: ${this.regionHasSubsidy ? 'Да' : 'Нет'}`);

            if (this.gasType === 'methane') {
                const individualSubsidyBase = this.installationCost * 2 / 3;
                const businessSubsidyBase = this.installationCost * 1 / 3;
                const individualLimit = this.subsidyLimits['individual'][this.selectedVehicle] || 0;
                const businessLimit = this.subsidyLimits['small-business'][this.selectedVehicle] || 0;

                console.log(`Лимит субсидии для физлиц/МСП: ${individualLimit.toLocaleString('ru-RU')} ₽`);
                console.log(`Лимит субсидии для крупных предприятий: ${businessLimit.toLocaleString('ru-RU')} ₽`);
                console.log(`Расчетная субсидия для физлиц/МСП (2/3 стоимости): ${individualSubsidyBase.toLocaleString('ru-RU')} ₽`);
                console.log(`Расчетная субсидия для крупных предприятий (1/3 стоимости): ${businessSubsidyBase.toLocaleString('ru-RU')} ₽`);
                if (this.applyKpgSubsidy && this.isKpgSubsidyAvailable) {
                    const statusText = this.ownerStatus === 'individual' ? 'физлицо' :
                        this.ownerStatus === 'small-business' ? 'МСП' : 'крупное предприятие';
                    console.log(`Применяемая субсидия (${statusText}): ${this.subsidyAmount.toLocaleString('ru-RU')} ₽`);
                } else {
                    console.log('Субсидия не применяется (чекбокс не выбран или программа недоступна в регионе).');
                }
            }
            console.log(`Стоимость установки без субсидии: ${this.installationCost.toLocaleString('ru-RU')} ₽`);

            console.log(`Стоимость установки с учетом субсидии: ${this.effectiveInstallationCost.toLocaleString('ru-RU')} ₽`);
            console.groupEnd();

            // Лизинг
            console.group('💼 Лизинг');
            console.log(`Доступность лизинга: ${this.isLeasingAvailable ? 'Да' : 'Нет'}`);
            if (this.isLeasingAvailable) {
                console.log(`Лимит лизинга для ${this.selectedVehicle}: ${this.maxLeasingAmount.toLocaleString('ru-RU')} ₽`);
                const requestedAmount = this.effectiveInstallationCost * (this.leasingPercentage / 100);
                console.log(`Запрошено в лизинг (${this.leasingPercentage}%): ${requestedAmount.toLocaleString('ru-RU')} ₽`);
                console.log(`Эффективная сумма в лизинг: ${this.effectiveLeasedAmount.toLocaleString('ru-RU')} ₽`);
                console.log(`Срок лизинга: 12 месяцев`);
                console.log(`Наценка за лизинг за год: 21%`);
                console.log(`Сумма за лизинг (год) + 21% годовых: ${(this.effectiveLeasedAmount * 1.21).toLocaleString('ru-RU')} ₽`);
                console.log(`Первоначальный платеж: ${this.initialPayment.toLocaleString('ru-RU')} ₽`);
                console.log(`Ежемесячный платеж: ${this.monthlyLeasingPayment.toLocaleString('ru-RU')} ₽`);
            } else {
                const reason = this.gasType !== 'methane' ? 'только для КПГ' : 'только для ЮЛ/ИП';
                console.log(`Причина недоступности: ${reason}`);
            }
            console.groupEnd();

            console.groupEnd(); // Закрываем основную группу
        },

        openModal(modalId) {
            console.log('Запрос на открытие модального окна для:', modalId);
            // Сначала сбрасываем все, чтобы было только одно активное окно
            this.showGgmtModal = false;
            this.showKpgSubsidyModal = false;
            this.showCleanEconomyModal = false;
            this.showGazoilModal = false;

            if (modalId === 'ggmt_rosneft_info') {
                this.showGgmtModal = true;
            } else if (modalId === 'kpg_subsidy_info') {
                this.showKpgSubsidyModal = true;
            } else if (modalId === 'clean_economy_info') {
                this.showCleanEconomyModal = true;
            } else if (modalId === 'gazoil_info') {
                this.showGazoilModal = true;
            }
        },

        adjustLeasingPercentage() {
            // Если текущий процент лизинга превышает максимально допустимый, корректируем его
            if (this.leasingPercentage > this.maxLeasingPercentage) {
                this.leasingPercentage = this.maxLeasingPercentage;
            }
        },

        // Обновленный selectVehicle уже содержит вызов adjustLeasingPercentage
        // Добавим вызов в обработчик изменения статуса владельца
        updateOwnerStatus() {
            this.adjustLeasingPercentage();
            this.logCalculationDetails();
        },

        // Метод для сопоставления региона из ipinfo.io
        mapRegionFromIpinfo(regionName) {
            // Нормализуем название региона для поиска
            const normalizedRegion = regionName.toUpperCase().trim();

            // Прямое сопоставление
            if (isoToRussianRegionMap[normalizedRegion]) {
                return isoToRussianRegionMap[normalizedRegion];
            }

            // Поиск по ключевым словам (если точного совпадения нет)
            for (const [key, value] of Object.entries(isoToRussianRegionMap)) {
                if (normalizedRegion.includes(key) || key.includes(normalizedRegion)) {
                    return value;
                }
            }

            // Если ничего не найдено, возвращаем null
            console.warn(`Не найдено сопоставление для региона: "${regionName}"`);
            return null;
        }
    };
};