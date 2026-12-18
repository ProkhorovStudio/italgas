class Calculator {
    static hostUrl = 'https://italgas.ru'

    /**
     * Loads an external script once; resolves when the script has executed.
     */
    static loadScript(src) {
        return new Promise((resolve, reject) => {
            const script = document.createElement('script')
            script.src = src
            script.onload = () => resolve()
            script.onerror = () => reject(new Error(`Failed to load script: ${src}`))
            document.head.appendChild(script)
        })
    }

    /**
     * Embeds the calculator: ensures autoGasCalculator() exists before any Alpine
     * runs on the injected markup (avoids races when the host page already loads Alpine).
     */
    static async init(elementId) {
        const element = document.getElementById(elementId)
        if (!element) {
            throw new Error('Element not found')
        }

        const link = document.createElement('link')
        link.rel = 'stylesheet'
        link.href = this.hostUrl + '/gascalc/auto-gas-calculator.css?v=' + Date.now()
        document.head.appendChild(link)

        if (typeof window.autoGasCalculator !== 'function') {
            await this.loadScript(this.hostUrl + '/gascalc/auto-gas-calculator.js?v=' + Date.now())
        }

        if (!window.Alpine) {
            await this.loadScript(this.hostUrl + '/gascalc/alpine.3.15.12.min.js')
        }

        element.innerHTML = this.getWidgetHtml()

        if (window.Alpine && typeof window.Alpine.initTree === 'function') {
            window.Alpine.initTree(element)
        }
    }

    static getWidgetHtml() {
        return '<div id="auto-gas-calculator" class="auto-gas-calculator" x-data="autoGasCalculator()">' +
            '    <div class="container">' +
            '        <div class="content">' +
            '            <h2>Калькулятор экономии на газе</h2>' +
            '            <div class="auto-gas-calculator-section">' +
            '                <span class="auto-gas-calculator-section-title">1. Тип впрыска</span>' +
            '                <div class="injection-options">' +
            '                    <div class="injection-option"' +
            '                         :class="{ active: effectiveInjectionType === \'mpi\' }"' +
            '                         @click="selectInjectionType(\'mpi\')">' +
            '                        <div class="injection-title">Распределённый впрыск</div>' +
            '                    </div>' +
            '                    <div class="injection-option"' +
            '                         :class="{ active: effectiveInjectionType === \'direct\', disabled: !isDirectInjectionApplicable }"' +
            '                         @click="selectInjectionType(\'direct\')">' +
            '                        <div class="injection-title">Прямой (непосредственный) впрыск</div>' +
            '                        <div class="injection-hint">GDI / TSI / TFSI / FSI</div>' +
            '                    </div>' +
            '                </div>' +
            '            </div>' +
            '            <div class="auto-gas-calculator-section auto-gas-calculator-section_row">' +
            '                <div class="auto-gas-calculator-section_2">' +
            '                    <span class="auto-gas-calculator-section-title">2. Выберите автомобиль</span>' +
            '                    <div class="vehicle-options">' +
            '                        <div class="vehicle-option" :class="{ active: selectedVehicle === \'M1-4\' }"' +
            '                             @click="selectVehicle(\'M1-4\')">' +
            '                            <div class="vehicle-icon">' +
            '                                <svg' +
            '                                        xmlns="http://www.w3.org/2000/svg"' +
            '                                        width="24"' +
            '                                        height="24"' +
            '                                        viewBox="0 0 24 24"' +
            '                                        fill="none"' +
            '                                        stroke="currentColor"' +
            '                                        stroke-width="2"' +
            '                                        stroke-linecap="round"' +
            '                                        stroke-linejoin="round"' +
            '                                >' +
            '                                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5"/>' +
            '                                </svg>' +
            '                            </div>' +
            '                            <div class="vehicle-title"><b>(M1) Легковой</b><br/>4 цил, <br/>бензин</div>' +
            '                        </div>' +
            '                        <div class="vehicle-option" :class="{ active: selectedVehicle === \'M1-6-8\' }"' +
            '                             @click="selectVehicle(\'M1-6-8\')">' +
            '                            <div class="vehicle-icon">' +
            '                                <svg' +
            '                                        xmlns="http://www.w3.org/2000/svg"' +
            '                                        width="24"' +
            '                                        height="24"' +
            '                                        viewBox="0 0 24 24"' +
            '                                        fill="none"' +
            '                                        stroke="currentColor"' +
            '                                        stroke-width="2"' +
            '                                        stroke-linecap="round"' +
            '                                        stroke-linejoin="round"' +
            '                                >' +
            '                                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5"/>' +
            '                                </svg>' +
            '                            </div>' +
            '                            <div class="vehicle-title"><b>(M1) Легковой</b><br/>6-8 цил, <br/>бензин</div>' +
            '                        </div>' +
            '                        <div class="vehicle-option" :class="{ active: selectedVehicle === \'N1\' }"' +
            '                             @click="selectVehicle(\'N1\')">' +
            '                            <div class="vehicle-icon">' +
            '                                <svg' +
            '                                        xmlns="http://www.w3.org/2000/svg"' +
            '                                        width="24"' +
            '                                        height="24"' +
            '                                        viewBox="0 0 24 24"' +
            '                                        fill="none"' +
            '                                        stroke="currentColor"' +
            '                                        stroke-width="2"' +
            '                                        stroke-linecap="round"' +
            '                                        stroke-linejoin="round"' +
            '                                >' +
            '                                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M5 17h-2v-6l2 -5h9l4 5h1a2 2 0 0 1 2 2v4h-2m-4 0h-6m-6 -6h15m-6 0v-5"/>' +
            '                                </svg>' +
            '                            </div>' +
            '                            <div class="vehicle-title"><b>(N1) Легкий грузовой</b><br/>4 цил, <br/>бензин</div>' +
            '                        </div>' +
            '                        <div class="vehicle-option" :class="{ active: selectedVehicle === \'N2\' }"' +
            '                             @click="selectVehicle(\'N2\')">' +
            '                            <div class="vehicle-icon">' +
            '                                <svg' +
            '                                        xmlns="http://www.w3.org/2000/svg"' +
            '                                        width="24"' +
            '                                        height="24"' +
            '                                        viewBox="0 0 24 24"' +
            '                                        fill="none"' +
            '                                        stroke="currentColor"' +
            '                                        stroke-width="2"' +
            '                                        stroke-linecap="round"' +
            '                                        stroke-linejoin="round"' +
            '                                >' +
            '                                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"/>' +
            '                                </svg>' +
            '                            </div>' +
            '                            <div class="vehicle-title"><b>(N2) Грузовой</b><br/>от 3,5 до 12 тонн, <br/>дизель</div>' +
            '                        </div>' +
            '                        <div class="vehicle-option" :class="{ active: selectedVehicle === \'N3\' }"' +
            '                             @click="selectVehicle(\'N3\')">' +
            '                            <div class="vehicle-icon">' +
            '                                <svg' +
            '                                        xmlns="http://www.w3.org/2000/svg"' +
            '                                        width="24"' +
            '                                        height="24"' +
            '                                        viewBox="0 0 24 24"' +
            '                                        fill="none"' +
            '                                        stroke="currentColor"' +
            '                                        stroke-width="2"' +
            '                                        stroke-linecap="round"' +
            '                                        stroke-linejoin="round"' +
            '                                >' +
            '                                    <path d="M7 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M17 17m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"/>' +
            '                                    <path d="M5 17h-2v-11a1 1 0 0 1 1 -1h9v12m-4 0h6m4 0h2v-6h-8m0 -5h5l3 5"/>' +
            '                                </svg>' +
            '                            </div>' +
            '                            <div class="vehicle-title"><b>(N3) Грузовой</b><br/>свыше 12 тонн, <br/>дизель</div>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '                <div class="auto-gas-calculator-section_1 ">' +
            '                    <div class="mileage-control-section">' +
            '                        <span class="auto-gas-calculator-section-title">3. Годовой пробег</span>' +
            '                        <div class="mileage-inputs">' +
            '                            <div class="mileage-input-container">' +
            '                                <div class="fuel-input-container">' +
            '                                    <input type="number" x-model.number="customMileage" @input="logCalculationDetails()"' +
            '                                           step="1000" min="10000" max="300000">' +
            '                                    <span class="fuel-unit">км</span>' +
            '                                </div>' +
            '                                <input type="range" min="10000" max="300000" step="500" x-model.number="customMileage"' +
            '                                       @input="logCalculationDetails()" class="fuel-consumption-slider">' +
            '                            </div>' +
            '                        </div>' +
            '                    </div>' +
            '                    <div class="fuel-consumption-section  ">' +
            '                        <span class="auto-gas-calculator-section-title">4. Ср. расход топлива:</span>' +
            '                        <div class="fuel-consumption-inputs">' +
            '                            <div class="fuel-consumption-input-container">' +
            '                                <div class="fuel-input-container">' +
            '                                    <input type="number" x-model.number="customConsumption"' +
            '                                           @input="logCalculationDetails()" step="0.1" min="1" max="50">' +
            '                                    <span class="fuel-unit" x-text="\'л/100 км\'"></span>' +
            '                                </div>' +
            '                                <input type="range" min="1" max="50" step="0.1" x-model.number="customConsumption"' +
            '                                       @input="logCalculationDetails()" class="fuel-consumption-slider">' +
            '                            </div>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '            </div>' +
            '            <div class="auto-gas-calculator-section auto-gas-calculator-section_row">' +
            '                <div class="auto-gas-calculator-section_1_2">' +
            '                    <span class="auto-gas-calculator-section-title">5. Регион переоборудования</span>' +
            '                    <div class="region-selection">' +
            '                        <select x-model="selectedRegion" @change="updateFuelPrices()">' +
            '                            <template x-for="regionData in displayRegions">' +
            '                                <option :value="regionData.value" x-text="regionData.display"></option>' +
            '                            </template>' +
            '                        </select>' +
            '                        <!-- Индикатор загрузки -->' +
            '                        <div class="loading-spinner" x-show="isLoadingFuelPrices"></div>' +
            '                    </div>' +
            '                    <span class="auto-gas-calculator-section-title">6. Статус владельца авто</span>' +
            '                    <select x-model="ownerStatus" @change="updateOwnerStatus()">' +
            '                        <option value="individual">Физическое лицо</option>' +
            '                        <option value="small-business">Юр.лицо или ИП (МСП)</option>' +
            '                        <option value="large-business">Юр.лицо или ИП, крупное предприятие</option>' +
            '                    </select>' +
            '                </div>' +
            '                <div class="auto-gas-calculator-section_1_2">' +
            '                    <span class="auto-gas-calculator-section-title">7. Вид газа</span>' +
            '                    <div class="gas-options  ">' +
            '                        <div class="gas-column  ">' +
            '                            <div class="gas-option"' +
            '                                 :class="{ active: gasType === \'propane\', disabled: !canUsePropane() }"' +
            '                                 @click="selectGasType(\'propane\')">' +
            '                                <div class="gas-option-container">' +
            '                                    <div class="flex-row-gas">' +
            '                                        <img src="https://omvlgbo.ru/img/check-box-icon-4-small.png" alt="Пропан">' +
            '                                        <div class="flex-col-gas">' +
            '                                            <div class="gas-title">Пропан</div>' +
            '                                        </div>' +
            '                                    </div>' +
            '                                    <div class="price-input">' +
            '                                        <div class="fuel-input-container">' +
            '                                            <input type="number" id="propane-price" x-model.number="displayPropanePrice"' +
            '                                                   :disabled="isPropanePriceInputDisabled" step="0.01" min="1">' +
            '                                            <span class="fuel-unit">руб/л</span>' +
            '                                        </div>' +
            '                                    </div>' +
            '                                </div>' +
            '                            </div>' +
            '                            <div class.bind="gas-discounts-section">' +
            '                                <template x-if="isCleanEconomyDiscountAvailable">' +
            '                                    <div class="discount-checkbox">' +
            '                                        <label class="toggle-switch">' +
            '                                            <input type="checkbox" x-model="applyCleanEconomyDiscount"' +
            '                                                   @change="logCalculationDetails()">' +
            '                                            <span class="toggle-slider"></span>' +
            '                                        </label>' +
            '                                        <span class="checkbox-label">Учитывать скидку 20% (Чистая Экономия OMVL/SAVER)' +
            '                                            <a href="#" @click.prevent="openModal(\'clean_economy_info\')"' +
            '                                               class="info-link">(описание)</a>' +
            '                                        </span>' +
            '                                    </div>' +
            '                                </template>' +
            '                                <template x-if="isGazoilDiscountAvailable">' +
            '                                    <div class="discount-checkbox">' +
            '                                        <label class="toggle-switch">' +
            '                                            <input type="checkbox" x-model="applyGazoilDiscount"' +
            '                                                   @change="logCalculationDetails()">' +
            '                                            <span class="toggle-slider"></span>' +
            '                                        </label>' +
            '                                        <span class="checkbox-label">Учитывать скидку 15% (Газойл)' +
            '                                            <a href="#" @click.prevent="openModal(\'gazoil_info\')" class="info-link">(описание)</a>' +
            '                                        </span>' +
            '                                    </div>' +
            '                                </template>' +
            '                            </div>' +
            '                        </div>' +
            '                        <div class="gas-column  ">' +
            '                            <div class="gas-option" :class="{ active: gasType === \'methane\' }"' +
            '                                 @click="selectGasType(\'methane\')">' +
            '                                <div class="gas-option-container">' +
            '                                    <div class="flex-row-gas"><img' +
            '                                            src="https://omvlgbo.ru/img/check-box-icon-5-small.png" alt="Метан">' +
            '                                        <div class="flex-col-gas">' +
            '                                            <div class="gas-title">Метан</div>' +
            '                                        </div>' +
            '                                    </div>' +
            '                                    <div class="price-input">' +
            '                                        <div class="fuel-input-container">' +
            '                                            <input type="number" id="methane-price" x-model.number="displayMethanePrice"' +
            '                                                   :disabled="isMethanePriceInputDisabled" step="0.01" min="1">' +
            '                                            <span class="fuel-unit">руб/м³</span>' +
            '                                        </div>' +
            '                                    </div>' +
            '                                </div>' +
            '                            </div>' +
            '                            <div class.bind="gas-discounts-section">' +
            '                                <template x-if="isGgmtDiscountAvailable">' +
            '                                    <div class="discount-checkbox">' +
            '                                        <label class="toggle-switch">' +
            '                                            <input type="checkbox" x-model="applyGgmtRosneftDiscount"' +
            '                                                   @change="logCalculationDetails()">' +
            '                                            <span class="toggle-slider"></span>' +
            '                                        </label>' +
            '                                        <span class="checkbox-label">Учитывать скидку 20% на КПГ (Газпром ГМТ / Роснефть)' +
            '                                            <a href="#" @click.prevent="openModal(\'ggmt_rosneft_info\')"' +
            '                                               class="info-link">(описание)</a>' +
            '                                        </span>' +
            '                                    </div>' +
            '                                </template>' +
            '                                <template x-if="isKpgSubsidyAvailable">' +
            '                                    <div class="discount-checkbox">' +
            '                                        <label class="toggle-switch">' +
            '                                            <input type="checkbox" x-model="applyKpgSubsidy"' +
            '                                                   @change="logCalculationDetails()">' +
            '                                            <span class="toggle-slider"></span>' +
            '                                        </label>' +
            '                                        <span class="checkbox-label">Учитывать субсидию на ГБО КПГ' +
            '                                            <a href="#" @click.prevent="openModal(\'kpg_subsidy_info\')"' +
            '                                               class="info-link">(описание)</a>' +
            '                                        </span>' +
            '                                    </div>' +
            '                                </template>' +
            '                            </div>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '            </div>' +
            '            <div class="results-section">' +
            '                <h3 class="results-section-title-result">Результаты расчета (<span x-text="selectedRegion"></span>)</h3>' +
            '                <div class="results-container">' +
            '                    <div class="results-row">' +
            '                        <div class="results-item">' +
            '                            <div class="results-label" x-text="baseFuelName + \' (ср. стоимость в регионе):\'"></div>' +
            '                            <div class="results-value" x-text="displayBaseFuelPrice.toFixed(2) + \' руб/л\'"></div>' +
            '                        </div>' +
            '                        <div class="results-item">' +
            '                            <div class="results-label"' +
            '                                 x-text="gasName + \', руб/\' + (gasType === \'propane\' ? \'л\' : \'м³\') + \':\'"></div>' +
            '                            <div class="results-value" x-text="displayGasPrice.toFixed(2)"></div>' +
            '                        </div>' +
            '                    </div>' +
            '                    <div class="results-row">' +
            '                        <div class="results-item">' +
            '                            <div class="results-label">Экономия в месяц:</div>' +
            '                            <div class="results-value amount-red" x-text="formatCurrency(yearlySavings / 12)"></div>' +
            '                        </div>' +
            '                        <div class="results-item">' +
            '                            <div class="results-label">Экономия в год:</div>' +
            '                            <div class="results-value amount-red" x-text="formatCurrency(yearlySavings)"></div>' +
            '                        </div>' +
            '                    </div>' +
            '                    <div class="results-row">' +
            '                        <div class="results-item">' +
            '                            <div class="results-label"' +
            '                                 x-text="\'Стоимость установки\' + (applyKpgSubsidy && isKpgSubsidyAvailable && gasType === \'methane\' ? \' с субсидией\' : \'\') + \':\'"></div>' +
            '                            <div class="results-value" x-text="displayEffectiveInstallationCost(effectiveInstallationCost)"></div>' +
            '                        </div>' +
            '                        <div class="results-item">' +
            '                            <div class="results-label">Окупаемость, месяцев:</div>' +
            '                            <div class="results-value" x-text="formatPaybackPeriod(paybackMonthsWithoutLeasing)"></div>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '                <p class="results-section-note" x-show="isDirectInjectionActive" x-cloak>' +
            '                    При прямом впрыске автомобиль работает в смешанном режиме, ориентировочно 85% газ и 15% бензин.' +
            '                </p>' +
            '                <p class="results-section-note">' +
            '                    Указанные расчеты не являются публичной офертой. Точную стоимость и условия предоставит специалист в' +
            '                    установочном центре.' +
            '                </p>' +
            '            </div>' +
            '            <div class="leasing-row pd-bottom-20">' +
            '                <div class="leasing-container leasing-col leasing-option" x-show="isLeasingAvailable">' +
            '                    <h3 class="lising-title">Льготный лизинг ITALGAS+ на 12 месяцев.</h3>' +
            '                    <p class="lising-description">Выберите размер лизингового платежа. <span' +
            '                            x-text="`Максимум в лизинг: ${formatCurrency(maxLeasingAmount)} (${maxLeasingPercentage}%)`"></span>' +
            '                    </p>' +
            '                    <div class="leasing-input-container">' +
            '                        <div class="leasing-display-container">' +
            '                            <div class="leasing-percentage-display">' +
            '                                <div class="percentage-icon">%</div>' +
            '                                <span class="percentage-value" x-text="leasingPercentage"></span>' +
            '                            </div>' +
            '                            <input type="range" min="0" :max="maxLeasingPercentage" x-model.number="leasingPercentage"' +
            '                                   class="leasing-slider">' +
            '                        </div>' +
            '                        <div class="leasing-range-labels">' +
            '                            <span class="range-min">0</span>' +
            '                            <span class="range-max" x-text="maxLeasingPercentage"></span>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '                <div class="results-section leasing-col" x-show="isLeasingAvailable">' +
            '                    <h3 class="results-section-title-result">Результаты расчета с лизингом</h3>' +
            '                    <div class="results-container">' +
            '                        <div class="results-row">' +
            '                            <div class="results-item">' +
            '                                <div class="results-label">Первоначальный платеж:</div>' +
            '                                <div class="results-value" x-text="formatCurrency(initialPayment)"></div>' +
            '                            </div>' +
            '                            <div class="results-item">' +
            '                                <div class="results-label">Лизинговый платеж в месяц:</div>' +
            '                                <div class="results-value" x-text="formatCurrency(monthlyLeasingPayment)"></div>' +
            '                            </div>' +
            '                        </div>' +
            '                        <div class="results-row">' +
            '                            <div class="results-item">' +
            '                                <div class="results-label">Сумма лизинговых платежей:</div>' +
            '                                <div class="results-value" x-text="formatCurrency(totalLeasingPayments)"></div>' +
            '                            </div>' +
            '                            <div class="results-item">' +
            '                                <div class="results-label">Чистая выгода за 5 лет:</div>' +
            '                                <div class="results-value amount-red"' +
            '                                     x-text="formatCurrency(netBenefitFiveYears)"></div>' +
            '                            </div>' +
            '                        </div>' +
            '                    </div>' +
            '                </div>' +
            '            </div>' +
            '            <!-- HTML-структуры для модальных окон -->' +
            '            <!-- Модальное окно для "Газпром ГМТ / Роснефть" -->' +
            '            <div class="modal-overlay" x-show="showGgmtModal" @click.self="showGgmtModal = false" x-transition.opacity' +
            '                 x-cloak>' +
            '                <div class="modal-content">' +
            '                    <button class="modal-close-button" @click="showGgmtModal = false">&times;</button>' +
            '                    <h4>Программа скидок Газпром ГМТ и Роснефть на КПГ</h4>' +
            '                    <h5>Программа Газпром ГМТ: Скидка на топливо. Переоборудование</h5>' +
            '                    <p>Получите скидку 20% на лимитированный объем КПГ в зависимости от типа транспортного средства до 5' +
            '                        лет. Срок действия скидки составляет 60 месяцев при переоборудовании и 36 месяцев при' +
            '                        дооборудовании транспортных средств.</p>' +
            '                    <p><b>Условия участия:</b></p>' +
            '                    <p>Участники: юридические лица и индивидуальные предприниматели, которые владеют транспортным' +
            '                        средством на правах собственности или лизинга (аренды) и переоборудовавшие транспортное средство' +
            '                        в партнерском ППТО.</p>' +
            '                    <p>Подробную информацию по программе можно посмотреть на сайте: <a' +
            '                            href="https://gazprom-agnks.ru/offers/skidka-na-toplivo-pereoborudovanie" target="_blank">https://gazprom-agnks.ru/offers/skidka-na-toplivo-pereoborudovanie</a>' +
            '                    </p>' +
            '                    <hr>' +
            '                    <h5>Программы от Роснефть*</h5>' +
            '                    <p>Переводите свой автопарк на компримированный природный газ (КПГ)' +
            '                        с поддержкой от организатора программ − ООО «Ванкорское УТТ».</p>' +
            '                    <p>Подробно с условиями участия в программах «ЧИСТАЯ ЭНЕРГИЯ» и «ECOPOLIS»' +
            '                        можно ознакомиться на сайте: <a href="https://rn-card.ru/turn/promo/40/" target="_blank">https://rn-card.ru/turn/promo/40/</a>' +
            '                    </p>' +
            '                    <small>*ООО «Ванкорское УТТ» является дочерним обществом ПАО «НК «Роснефть» и осуществляет развитие' +
            '                        газозаправочных проектов в сети АЗС «ПАО «НК Роснефть».</small>' +
            '                </div>' +
            '            </div>' +
            '            <!-- Модальное окно для "Госсубсидия на ГБО КПГ" -->' +
            '            <div class="modal-overlay" x-show="showKpgSubsidyModal" @click.self="showKpgSubsidyModal = false"' +
            '                 x-transition.opacity x-cloak>' +
            '                <div class="modal-content">' +
            '                    <button class="modal-close-button" @click="showKpgSubsidyModal = false">&times;</button>' +
            '                    <h4>Государственная субсидия на установку ГБО КПГ</h4>' +
            '                    <p>Программа субсидирования перевода транспортных средств на КПГ предусматривает скидку на установку' +
            '                        метанового газобаллонного оборудования в размере до 78% от общей стоимости работ. Для физ. лиц,' +
            '                        представителей малого и среднего бизнеса действует двойной повышающий коэффициент.</p>' +
            '                    <p>Участие в программе доступно юридическим и физическим лицам старше 18 лет.</p>' +
            '                    <p>Автомобиль должен быть не старше 15 лет, пробег не выше 500 000 км.</p>' +
            '                    <p>Подробную информацию об установке ГБО OMVL и SAVER по программе субсидирования можно посмотреть' +
            '                        на сайте: <a href="http://ecogas.italgas.ru" target="_blank">ecogas.italgas.ru</a></p>' +
            '                </div>' +
            '            </div>' +
            '            <!-- Модальное окно для "Чистая Экономия OMVL/SAVER" -->' +
            '            <div class="modal-overlay" x-show="showCleanEconomyModal" @click.self="showCleanEconomyModal = false"' +
            '                 x-transition.opacity x-cloak>' +
            '                <div class="modal-content">' +
            '                    <button class="modal-close-button" @click="showCleanEconomyModal = false">&times;</button>' +
            '                    <h4>Программа \'Чистая Экономия\' с OMVL и SAVER (Пропан)</h4>' +
            '                    <p>По программе Чистая Экономия можно установить ГБО OMVL и SAVER и вернуть полную стоимость' +
            '                        установки (кешбэк 100%) на бонусную карту и расплачиваться начисленными бонусами в сети газовых' +
            '                        заправок «Газпром», участвующих в акции.</p>' +
            '                    <p><b>Программа распространяется только на ГБО пропан!</b></p>' +
            '                    <p>Принимать участие могут только физические лица, достигшие 18 лет.</p>' +
            '                    <p>Подробную информацию по программе Чистая Экономия с OMVL и SAVER можно посмотреть на сайте: <a' +
            '                            href="http://cashback.omvlgbo.ru" target="_blank">cashback.omvlgbo.ru</a></p>' +
            '                </div>' +
            '            </div>' +
            '            <!-- Модальное окно для "Газойл" -->' +
            '            <div class="modal-overlay" x-show="showGazoilModal" @click.self="showGazoilModal = false"' +
            '                 x-transition.opacity x-cloak>' +
            '                <div class="modal-content">' +
            '                    <button class="modal-close-button" @click="showGazoilModal = false">&times;</button>' +
            '                    <h4>Программа скидок \'Газойл\' (Пропан)</h4>' +
            '                    <p>«Газойл» совместно с официальными партнерами премиального итальянского ГБО OMVL запустили акцию' +
            '                        «Вернем до 100% стоимости комплекта ГБО и установки».</p>' +
            '                    <p>Бонусными баллами, которые начисляются на карту вы можете оплачивать до 100% топлива в сети АГЗС' +
            '                        «Газойл».</p>' +
            '                    <p><b>Условия акции:</b></p>' +
            '                    <ul>' +
            '                        <li>Вы покупаете и устанавливаете оборудование в центрах-партнерах OMVL. После установки ГБО' +
            '                            получаете в сервисе карту «Газойл»;' +
            '                        </li>' +
            '                        <li>При каждой заправке предоставляете карту кассиру;</li>' +
            '                        <li>Ежемесячно с 1 по 5 число на карту будут начисляться бонусы — 15% от суммы заправок за' +
            '                            предыдущий месяц.' +
            '                        </li>' +
            '                    </ul>' +
            '                    <p>Подробную информацию по программе можно посмотреть на сайте: <a' +
            '                            href="https://gbogazoil.uk-gk-gazoil.ru/"' +
            '                            target="_blank">https://gbogazoil.uk-gk-gazoil.ru/</a></p>' +
            '                </div>' +
            '            </div>' +
            '        </div>' +
            '    </div>' +
            '</div>'
    }
}
