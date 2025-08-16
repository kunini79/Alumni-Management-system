import React, { useState } from 'react';
import './App.css';
import './pages/Dashboard.css';
import './pages/LoginPage.css';
import AdminDashboard from './pages/AdminDashboard';
import UserDashboard from './pages/UserDashboard';

function App() {
  const [auth, setAuth] = useState(null); // null, 'admin', or 'user'
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');

  const handleLogin = (e) => {
    e.preventDefault();
    if (email === 'admin@aun.edu.ng' && password === 'admin123') {
      setAuth('admin');
      setError('');
    } else if (email === 'user@aun.edu.ng' && password === 'user123') {
      setAuth('user');
      setError('');
    } else {
      setError('Invalid credentials');
    }
  };

  const handleLogout = () => {
    setAuth(null);
    setEmail('');
    setPassword('');
    setError('');
  };

  if (auth === 'admin') {
    return <AdminDashboard onLogout={handleLogout} />;
  }
  if (auth === 'user') {
    return <UserDashboard onLogout={handleLogout} />;
  }

  return (
    <div className="app-container">
      <img className="logo" src="https://upload.wikimedia.org/wikipedia/en/2/2e/American_University_of_Nigeria_logo.png" alt="AUN Logo" />
      <h1>AUN Alumni Management System</h1>
      <p>Welcome to the American University of Nigeria Alumni Portal.</p>
      <form className="login-container" onSubmit={handleLogin} style={{marginBottom: '32px'}}>
        <h2>Login</h2>
        <input
          type="email"
          placeholder="Email"
          value={email}
          onChange={(e) => setEmail(e.target.value)}
          required
        />
        <input
          type="password"
          placeholder="Password"
          value={password}
          onChange={(e) => setPassword(e.target.value)}
          required
        />
        <button type="submit" className="button">Login</button>
        {error && <p className="error">{error}</p>}
      </form>
      <div className="features">
        <h2>Key Features</h2>
        <ul>
          <li>Alumni Registration & Profile Management</li>
          <li>Event Announcements & RSVP</li>
          <li>Job Board & Opportunities</li>
          <li>Donations & Fundraising</li>
          <li>Messaging & Networking</li>
          <li>Admin Dashboard</li>
        </ul>
      </div>
    </div>
  );
}

export default App;