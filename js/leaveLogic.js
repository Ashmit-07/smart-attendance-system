function calculateScore(){

let reason = document.getElementById("reason").value;
let urgency = document.getElementById("urgency").value;
let proof = document.getElementById("proof").value;
let leaveDays = parseInt(document.querySelector("input[name='days']").value);

let proofFile = document.querySelector("input[name='proof_file']").value;

if(isNaN(leaveDays) || leaveDays <= 0){
alert("Please enter a valid number of leave days.");
return false;
}

if(proof === "Yes" && proofFile === ""){
alert("Please upload a proof document.");
return false;
}

let score = 0;

/* Reason scoring */

if(reason == "Medical") score += 4;
else if(reason == "Family") score += 3;
else if(reason == "Personal") score += 2;

/* Urgency scoring */

if(urgency == "High") score += 3;
else if(urgency == "Medium") score += 2;
else if(urgency == "Low") score += 1;

/* Proof scoring */

if(proof == "Yes") score += 2;

document.getElementById("score").value = score;

let status = "";

if(score >= 8)
status = "Approved";

else if(score >= 5)
status = "Conditional";

else
status = "Absent";

document.getElementById("status").value = status;

return true;

}



function predictAttendance(){

let total = parseInt(document.getElementById("total_classes").value);
let attended = parseInt(document.getElementById("classes_attended").value);
let leaveDays = parseInt(document.querySelector("input[name='days']").value);

if(isNaN(total) || isNaN(attended) || isNaN(leaveDays))
return;

let newTotal = total + leaveDays;

let percentage = (attended / newTotal) * 100;

if(percentage < 75){
alert("Warning: Taking this leave may drop your attendance below 75%");
}

}

document.getElementById("status").addEventListener("change", function(){
    document.getElementById("preview").innerText =
    "Predicted Leave Status: " + this.value;
});