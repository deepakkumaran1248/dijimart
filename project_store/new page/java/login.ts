vconst express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");

const app = express();
app.use(cors());
app.use(express.json());

// Database
mongoose.connect("mongodb://127.0.0.1:27017/login_db")
.then(() => console.log("Database Connected"));
{
  "username": "deepak",
  "password": "12345"
}

// API
app.post("/api/login", async (req, res) => {
  const User = mongoose.model("User");

  const { username, password } = req.body;
  const user = await User.findOne({ username, password });

  if (user) {
    res.json({ success: true });
  } else {
    res.json({ success: false });
  }
});

// Model
mongoose.model("User", new mongoose.Schema({
  username: String,
  password: String
}));

app.listen(5000, () => {
  console.log("Server running on port 5000");
});
const express = require("express");
const mongoose = require("mongoose");
const cors = require("cors");

const app = express();
app.use(cors());
app.use(express.json());

// Database
mongoose.connect("mongodb://127.0.0.1:27017/login_db")
.then(() => console.log("Database Connected"));

// API
app.post("/api/login", async (req, res) => {
  const User = mongoose.model("User");

  const { username, password } = req.body;
  const user = await User.findOne({ username, password });

  if (user) {
    res.json({ success: true });
  } else {
    res.json({ success: false });
  }
});

// Model
mongoose.model("User", new mongoose.Schema({
  username: String,
  password: String
}));

app.listen(5000, () => {
  console.log("Server running on port 5000");
});

