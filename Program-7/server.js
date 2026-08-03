const express = require('express');
const mongoose = require('mongoose');
const app = express();
app.use(express.urlencoded({ 
    extended: true
 }));
mongoose.connect("mongodb://localhost:27017/EmployeeDB")
   .then(() => { console.log("mongodb connected") }) // true
   .catch((err) => { console.log(err) }); // false
   const employeeSchema = new mongoose.Schema({
    empid: String,
    name: String,
    department: String,
});
const Employee = mongoose.model('Employee', employeeSchema);

app.get("/",(req, res) => {
    res.sendFile(__dirname + "/index.html");

});

app.post("/add",async(req, res) =>{
    try{
        await Employee.create({
            empid: req.body.empid,
            name: req.body.name,
            department: req.body.department
        });
        console.log("Employee added successfully");
         res.send("Employee added successfully");
    }catch(err){
        res.send(err);
    }
});

 app.listen(3000, () => {
    console.log('Server is running on port 3000');
 });