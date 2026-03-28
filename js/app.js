const API_BASE = "http://localhost/module_c_api.php";


const state = {
    history: [],
    current: 'carparks'
}

const titleMap = {
    carparks: 'Carparks',
    events: 'Events',
    weather: 'Weather',
    travel: 'Travel',
    settings: 'Settings'
}

const mainContent = document.getElementById('mainContent');
const viewTitle = document.getElementById('viewTitle');
const backBtn = document.getElementById('backBtn');
const navButtons = document.querySelectorAll('.nav-btn');

navButtons.forEach(btn => {
    btn.addEventListener('click', () => {
        pushView(btn.dataset.view)
    });
});


/**
 * This function is for header
 * @param {*} view 
 */
function setHeader(view)
{
    navButtons.forEach(btn => {
        btn.classList.toggle('active', btn.dataset.view === view);
    });
}
/**
 * This function is for Active
 * @param {*} view 
 */
function setActive(view)
{
    viewTitle.textContent = titleMap[view] ?? 'Carparks';
}

/**
 * this function is to push View
 * @param {*} view 
 * @returns 
 */
function pushView(view)
{
    if(state.current === view) return;

    state.history.push(state.current);
    state.current = view;
    render();
}


async function render()
{
    setHeader(state.current);
    setActive(state.current);

    switch(state.current)
    {
        case 'carparks':
            renderCarparks();
            break;
        case 'weather':
            renderWeather();
            break;
        case 'events':
            renderEvents();
            break;
        case 'travel':
            renderTravel();
            break;
        case 'settings':
            renderSettings();
    }
}

async function renderCarparks()
{
    // mainContent.innerHTML = `Loading Carparks...`;
    const res = await fetch(API_BASE + '/carparks.json');
    const data = await res.json();

    mainContent.innerHTML = "";

    Object.entries(data).forEach(([name,details]) => {
        let carpark_container = document.createElement("div");

        carpark_container.innerHTML += name + "<br>";
        carpark_container.innerHTML += details.availableSpaces + "<br>";
        carpark_container.innerHTML += details.latitude + "<br>";
        carpark_container.innerHTML += details.longitude + "<br>";
        carpark_container.innerHTML += details.location + "<br>";
        carpark_container.classList.add('carpark-card');
        mainContent.append(carpark_container);

    });
}
async function renderEvents()
{
    const res = await fetch(API_BASE + '/events.json');
    const data = await res.json();

    let event_container = document.getElementById('mainContent');

    event_container.innerHTML = `
        Beginning Date: <input type="date"> <br>
        Ending Date: <input type="date">    <br>
    `;

    data.events.forEach(event => {
        event_container.innerHTML += event.title + "<br>";
        event_container.innerHTML += "<img src='http://localhost" + event.image + " '/>"  + "<br>"
        event_container.innerHTML += event.date + "<br>";

    });
}
async function renderWeather()
{
    // mainContent.innerHTML = `Loading Weather...`;
    const res = await fetch(API_BASE + '/weather.json');
    const data = await res.json();

    weatherHTML = await Promise.all(
        data.map(async weather => {
            svgRes = await fetch(`images/${weather.status}.svg`);
            svgText = await svgRes.text();

            return `
            
                <div class="weather">
                 
                    <div class="weather-card">
                       ${weather.date}
                             ${svgText}
                        <p> ${weather.lower_temperature} - ${weather.upper_temperature}℃</p>
                        <p> ${weather.status}</p>
                    </div>
                  
                </div>
            
            
            
            `;
        })

       
    );

     mainContent.innerHTML = `
     
        <div class="weatherContainer">
            ${weatherHTML.join("")}
        </div>
     
     
     `;


}
async function renderTravel()
{
    // mainContent.innerHTML = `Loading Travel...`;
    const res = await fetch(API_BASE + '/travel.json');
    const data = await res.json();

    mainContent.innerHTML = `
        Travel Plans <button class="travel-btn"> + </button>

    `;

    let btn = document.querySelector('.travel-btn');

    btn.onclick = () => {
        let dialog = document.querySelector('.travel-dialog');
        if(dialog)
            {
                dialog.showModal()
            };
    }

   

}
async function renderSettings()
{
    // mainContent.innerHTML = `Loading settings...`;

    mainContent.innerHTML = `
    
        <section> 
        <h1>Carparks</h1>
        <input type="radio" checked >Alphabetical <br>
        <input type="radio" checked >Distance
        
        
        </section>

        <hr>

        <section> 
        <h1>Theme</h1>
        <input type="radio"  >Dark <br>
        <input type="radio"  >Light
        <input type="radio" checked >Sstem
        
        
        </section>
    
    
    
    `;
}



navigator.geolocation.getCurrentPosition(option => {

});