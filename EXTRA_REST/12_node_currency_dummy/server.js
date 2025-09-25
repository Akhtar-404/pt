const express = require('express');
const app = express();
const PORT = 4000;
const rates = { USD: 1, INR: 83.3, EUR: 0.92 };
app.get('/convert', (req,res)=>{
  const from = (req.query.from||'USD').toUpperCase();
  const to = (req.query.to||'INR').toUpperCase();
  const amount = parseFloat(req.query.amount || '1');
  if (!rates[from] || !rates[to]) return res.status(400).json({error:'Unsupported currency'});
  const usd = amount / rates[from];
  const out = +(usd * rates[to]).toFixed(2);
  res.json({ from, to, amount, result: out });
});
app.listen(PORT, ()=> console.log(`Currency API running at http://localhost:${PORT}`));
