import { apiRequest } from "../../utils/apiclient.js";
import BucketStore from "../../stores/BucketStore.js";
import Loader from '../../utils/loader.js';
import Dialog from "../../utils/dialog.js";

const blacklistRoute = "/blacklist"
const bucketStore = new BucketStore();
const btnBuscar = document.getElementById('blacklist-search-btn');
const btnServerDelete = document.getElementById('blacklist-delete-btn');

const btnPbxBuscar = document.getElementById('pbx-search-btn');
const btnPbxDelete = document.getElementById('pbx-delete-btn');

const messages = document.getElementById('results');
const bucketsresults = document.getElementById("buckets-results");
const pbxtableresults = document.getElementById("pbx-results");

const finderResults = document.getElementById("finderResults");
const blacklist = document.getElementById('blacklist');
const blacklistresults = document.getElementById('blacklist-search-results');
const pbxresults = document.getElementById('server-search-results');

const tabsContent = {
  "blacklist-search-results": false,
  "server-search-results": false,
};

if(btnBuscar) {
    btnBuscar.addEventListener("click", deleteBlacklistServer);
}


if(btnBuscar) {
    btnBuscar.addEventListener("click", searchClients);
}

if(btnPbxBuscar) {
    btnPbxBuscar.addEventListener("click", searchInPbx);
}

if(btnPbxDelete) {
    btnPbxDelete.addEventListener("click", deleteInPbx)
}

async function loadBuckets() {
    let response = await apiRequest({
        route: `/buckets/list`,
        method: "POST",
    });
    const rawBuckets = JSON.parse(response.data);
    bucketStore.load(rawBuckets);
}

document.addEventListener("DOMContentLoaded", async () => {
    await loadBuckets();

    document.addEventListener("click", async e => {
        const btnExpTab = e.target.closest(".exp-btn-subtab");
        if(btnExpTab) {
            changeFileData(btnExpTab)
        }
    });

});

async function deleteInPbx() {
    Loader.show("Eliminando de registros");

    let recordsdeleted=0;

    let response = await apiRequest({
        route: `${blacklistRoute}/${blacklist.value}/pbxdelete`,
        method: "POST",
        data: {
            value:blacklist.value
        }
    });

    if(!response.empty) {
        console.log(response.data);
        recordsdeleted += parseInt(response.data.leadsupdated);
    }
    tabsContent["server-search-results"]=true;
    Loader.setText( recordsdeleted + " registros eliminados");

    setTimeout(() => {
        Loader.hide();
    }, 1000);            
}


async function searchInPbx() {
    pbxresults.classList.add('hidden');
    pbxtableresults.innerHTML="";

    Loader.show("Procesando búsqueda...");
    let response = await apiRequest({
        route: `${blacklistRoute}/${blacklist.value}/pbxfinder`,
        method: "GET",
    });
    if(!response.empty) {
        pbxtableresults.insertAdjacentHTML('beforeend', response.data);
        lucide.createIcons();
    }
    tabsContent["server-search-results"] = true;
    Loader.setText( pbxtableresults.rows.length + " registros encontrados");
    setTimeout(() => {
        Loader.hide();
    }, 1000);            
    pbxresults.classList.remove('hidden');
}

async function deleteBlacklistServer() {

    let bucketsdeleted = 0;
    let recordsdeleted = 0;

    Loader.show("Procesando eliminación...");
    for (const b of bucketStore.buckets) {
        Loader.setText("Eliminando de " + b.name);
        let response = await apiRequest({
        route: `${blacklistRoute}/${b.id}/delete`,
            method: "POST",
            data: {
                bucket:b.id,
                blacklist_id:blacklist.value
            }
        });
        if(!response.empty) {
            bucketsdeleted++;
            recordsdeleted += parseInt(response.data.rows);
        }
    }
    tabsContent["blacklist-search-results"]=true;
    Loader.setText( recordsdeleted + " registros eliminados");
    setTimeout(() => {
        Loader.hide();
    }, 1000);            
}

async function searchClients() {
    blacklistresults.classList.add('hidden');
    bucketsresults.innerHTML="";
    const blfound = document.getElementById('blfound');
    const blnotfound = document.getElementById('blnotfound');
    const blbuckets = document.getElementById('blbuckets');

    const blcounters = {
        "found": 0,
        "notfound": 0
    };

    Loader.show("Procesando búsqueda...");
    for (const b of bucketStore.buckets) {
        console.log(b);
        Loader.setText("Buscando en " + b.name);
        let response = await apiRequest({
            route: `${blacklistRoute}/${b.id}/finder`,
            method: "POST",
            data: {
                bucket:b.id,
                blacklist_id:blacklist.value
            }
        });
        if(!response.empty) {
            bucketsresults.insertAdjacentHTML('beforeend', response.data);
            blcounters.found++;
            lucide.createIcons();
        } else {
            blcounters.notfound++;
        }
    }

    blfound.innerHTML = blcounters.found;
    blnotfound.innerHTML = blcounters.notfound;
    blbuckets.innerHTML = bucketsresults.rows.length;
    tabsContent["blacklist-search-results"] = true;

    Loader.setText( bucketsresults.rows.length + " registros encontrados");
    setTimeout(() => {
        Loader.hide();
    }, 1000);            
    blacklistresults.classList.remove('hidden');
}

async function changeFileData(btn) {

    const tabid = btn.dataset.tab;
    const outerContainer = document.querySelector('.exp-btn-subtabs');
    const selectedElement = outerContainer.querySelector('.active');
    const elementtoactivate = document.getElementById(tabid);
    const elementtoinactivate = document.getElementById(selectedElement.dataset.tab);

    if(selectedElement) {
        const prevtabresults = document.getElementById(selectedElement.dataset.results);;
        const nexttabresults = document.getElementById(btn.dataset.results);;

        selectedElement.classList.remove("active");
        elementtoinactivate.classList.remove('active');
        elementtoactivate.classList.add('active');
        prevtabresults.classList.add('hidden');
        if(tabsContent[btn.dataset.results]) {
            nexttabresults.classList.remove('hidden');
        }
        btn.classList.add("active");
    }

}
