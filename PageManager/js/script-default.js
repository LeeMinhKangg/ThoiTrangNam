function updateClock(){
    let clockElement = document.querySelector(".default-time");
    let dateElement = document.querySelector(".default-date");
    let now = new Date();

    let daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    let dayOfWeek = daysOfWeek[now.getDay()];

    let day = now.getDate();
    let month = now.getMonth() + 1;
    let monthText = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
    let textMonth = monthText[now.getMonth()];
    let year = now.getFullYear();

    let hours = now.getHours();
    let minutes = now.getMinutes();
    let seconds = now.getSeconds();

    let displayHours = hours < 10 ? '0' + hours : hours;
    let displayMinutes = minutes < 10 ? '0' + minutes : minutes;
    let displaySeconds = seconds < 10 ? '0' + seconds : seconds;

    dateElement.innerHTML = dayOfWeek + ", " + textMonth + " " + day + ", " + year;
    clockElement.innerHTML = displayHours + ":" + displayMinutes + ":" + displaySeconds + ((displayHours >= 12) ? " PM" : " AM");
}

setInterval(updateClock, 1000);
updateClock();