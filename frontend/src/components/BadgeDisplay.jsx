import React from 'react';

const BadgeDisplay = ({ currentBadge, nextBadge, currentIcon, nextIcon }) => {
  return (
    <div className="badge-display">
      <div className="current-badge">
        <h2>Current Badge</h2>
        <div className="badge-card current">
          <span className="badge-icon">{currentIcon}</span>
          <span className="badge-name">{currentBadge}</span>
        </div>
      </div>
      
      {nextBadge !== 'None' && (
        <div className="next-badge">
          <h2>Next Badge</h2>
          <div className="badge-card next">
            <span className="badge-icon">{nextIcon}</span>
            <span className="badge-name">{nextBadge}</span>
          </div>
        </div>
      )}
    </div>
  );
};

export default BadgeDisplay;