import React from 'react';

const AchievementCard = ({ title, unlocked }) => {
  return (
    <div className={`achievement-card ${unlocked ? 'unlocked' : 'locked'}`}>
      <div className="achievement-icon">
        {unlocked ? '🏆' : '🔒'}
      </div>
      <h4 className="achievement-title">{title}</h4>
      <div className="achievement-status">
        {unlocked ? 'UNLOCKED' : 'LOCKED'}
      </div>
    </div>
  );
};

export default AchievementCard;