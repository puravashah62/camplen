function validateRegister(){
    let inputs = document.querySelectorAll("input");
    for(let input of inputs){
        if(input.value.trim()==""){
            alert("All fields required!");
            return false;
        }
    }
    return true;
}

function validateLogin(){
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if(email=="" || password==""){
        alert("All fields required!");
        return false;
    }
    return true;
}

function validateComplaint(){
    let subject = document.querySelector("input[name='subject']").value;
    let desc = document.querySelector("textarea").value;

    if(subject=="" || desc==""){
        alert("Please fill all fields!");
        return false;
    }
    return true;
}

setTimeout(()=>{
    let alerts=document.querySelectorAll(".auto-close");
    alerts.forEach(alert=>alert.style.display="none");
},3000);

// Counter animation
// document.querySelectorAll(".counter").forEach(counter=>{
//     let update=()=>{
//         let target=+counter.innerText;
//         let count=0;
//         let step=Math.ceil(target/50);
//         let interval=setInterval(()=>{
//             count+=step;
//             if(count>=target){
//                 counter.innerText=target;
//                 clearInterval(interval);
//             }else{
//                 counter.innerText=count;
//             }
//         },20);
//     };
//     update();
// });
