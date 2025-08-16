import React from 'react';
import PropTypes from 'prop-types';

function UserDashboard({ onLogout }) {
  return (
    <div className="dashboard-container">
      <h2>User Dashboard</h2>
      <p>Welcome, Alumni! View your profile, events, jobs, and connect with others.</p>
      <button onClick={onLogout}>Logout</button>
    </div>
  );
}

UserDashboard.propTypes = {
  onLogout: PropTypes.func.isRequired,
};

export default UserDashboard;