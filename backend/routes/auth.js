const express = require('express');
const jwt = require('jsonwebtoken');
const router = express.Router();

// Demo users
const users = [
  { email: 'admin@aun.edu.ng', password: 'admin123', role: 'admin' },
  { email: 'user@aun.edu.ng', password: 'user123', role: 'user' },
];

// Secret for signing tokens (in prod store in env)
const SECRET = process.env.JWT_SECRET || 'dev_secret_for_demo';

router.post('/login', (req, res) => {
  const { email, password } = req.body;
  const user = users.find((u) => u.email === email && u.password === password);
  if (!user) return res.status(401).json({ message: 'Invalid credentials' });

  const token = jwt.sign({ email: user.email, role: user.role }, SECRET, { expiresIn: '2h' });
  res.json({ token, role: user.role });
});

module.exports = router;
