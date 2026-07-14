// const scrollTop = document.querySelector('.scroll-top');

// const smallScreen = window.matchMedia('(max-width: 1199.5px)').matches;
const smallScreen = window.matchMedia('(max-width: 991.5px)').matches;
// const menuBreakPoint = window.matchMedia('(max-width: 991.5px)').matches;
const hasTouch = 'ontouchstart' in window || navigator.maxTouchPoints;
const isMobile = smallScreen && hasTouch;
const isTablet = window.innerWidth < 1600 && hasTouch;
const isDesktop = !smallScreen && window.matchMedia('(hover: hover)').matches;
const mainNavToggler = document.getElementById('mainNavToggler');
const mapMainToggler = document.getElementById('mapMainToggler');
const mapPopupToggler = document.getElementById('mapPopupToggler');
const mapPopupClose = document.getElementById('mapPopupClose');

const arriaToggleArr = [mainNavToggler, mapMainToggler, document.getElementById('mapFiltersToggler'), document.getElementById('mapLegendToggler')];

const ariaToggle = function (element) {
    if (element.getAttribute('aria-expanded') === 'false') {
        element.setAttribute('aria-expanded', 'true');
    } else {
        element.setAttribute('aria-expanded', 'false');
    }
};
const resetAllElm = elmCLass => {
    const els = [...document.querySelectorAll(`.${elmCLass}`)].filter(e => e.getAttribute('aria-expanded') === 'true');

    els.map(el => {
        ariaToggle(el);
    });
};

const resetAllExcept = el => {
    const elmCLass = el.className;
    const els = [...document.querySelectorAll(`.${elmCLass}`)].filter(e => e.getAttribute('aria-expanded') === 'true');

    els.map(elm => {
        el !== elm ? ariaToggle(elm) : '';
    });
};

arriaToggleArr.forEach(toggler => {
    if (toggler !== null) {
        toggler.addEventListener('click', e => {
            e.preventDefault();
            console.log(e.target);
            ariaToggle(e.target);
        });
    }
});

if (mapPopupToggler) {
    mapPopupToggler.addEventListener('click', e => {
        e.preventDefault();
        ariaToggle(e.target);

        if (map != undefined) {
            map.invalidateSize();
        }
    });

    mapPopupClose.addEventListener('click', e => {
        ariaToggle(e.target);
        ariaToggle(document.getElementById('mapPopupToggler'));
    });
}

const tables = [...document.querySelectorAll('table')];

if (tables.length > 0) {
    tables.forEach(table => {
        const tableContainer = document.createElement('div');
        tableContainer.classList.add('table-container');

        tableContainer.appendChild(table.cloneNode(true));
        table.parentNode.replaceChild(tableContainer, table);
    });
}


accessibility({
    parentSelector: 'body',
    navSelector: '.main-nav',
    mainSelector: 'main',
    linkSelector: 'h2',
    lng: document.querySelector('html').getAttribute('lang'),
    hideSelectors: ['img', 'video', 'svg', 'canvas', '#map'], 
    textVersionOnCallbacks: [''],
    textVersionOffCallbacks: [
        () => {
            msnryHandler();
        }
    ]
});

// const mapForm = document.getElementById('mapFormInputs');
// if (mapForm) {
//     const mapFormSelects = [...mapForm.querySelectorAll('select')].filter(select => select.hasAttribute('data-autocomplete'));

//     mapFormSelects.forEach((select, i) => {
//         const autoCompleteInputMarkup = `
//     <input type="text" id="autocompleteInput-${i}" placeholder="Start typing..." autocomplete="off" aria-label="напишете търсената от вас опция"/>
//     <ul id="suggestions-${i}" class="select-options" role="listbox" hidden></ul>`;

//         select.insertAdjacentHTML('beforeBegin', autoCompleteInputMarkup);

//         const list = document.getElementById(`suggestions-${i}`);
//         const input = document.getElementById(`autocompleteInput-${i}`);
//         const options = Array.from(select.options);

//         const inputEventHandler = () => {
//             const val = input.value.toLowerCase();
//             list.innerHTML = '';

//             const matches = options.filter(opt => opt.text.toLowerCase().includes(val));

//             if (matches.length === 0 || val === '') {
//                 list.hidden = true;
//                 return;
//             }

//             matches.forEach((opt, i) => {
//                 const li = document.createElement('li');
//                 li.textContent = opt.text;
//                 li.setAttribute('role', 'option');
//                 li.style.cursor = 'pointer';
//                 li.addEventListener('mousedown', () => {
//                     input.value = opt.text;
//                     select.value = opt.value;
//                     list.hidden = true;
//                 });
//                 list.appendChild(li);
//             });

//             list.hidden = false;
//         };

//         input.addEventListener('input', inputEventHandler);

//         input.addEventListener('keydown', e => {
//             if (e.key === 'Escape') {
//                 list.hidden = true;
//             }
//         });

//         document.addEventListener('click', e => {
//             if (!input.contains(e.target) && !list.contains(e.target)) {
//                 list.hidden = true;
//             }
//         });

//         select.addEventListener('change', () => {
//             input.value = select.options[select.selectedIndex].text;
//         });
//     });
// }
