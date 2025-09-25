const express = require('express');
const cors = require('cors');
const app = express();
const PORT = 3000;
app.use(cors());
app.get('/time', (req, res) => {
  const currentTime = new Date().toLocaleString();
  res.json({ time: currentTime });
});
app.listen(PORT, () => {
  console.log(`Time Server running at http://localhost:${PORT}`);
});
