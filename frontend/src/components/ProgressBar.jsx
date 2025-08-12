import React from 'react';

const ProgressBar = ({ current, target, remaining, nextBadge }) => {
    const progress = target > 0 ? ((current / target) * 100) : 100;

    if (nextBadge === 'None') {
        return (
            <div className="progress-section">
                <h3>🎉 Maximum Level Reached!</h3>
                <p>You've achieved the highest badge available!</p>
            </div>
        );
    }
    const currencyFormat = { minimumFractionDigits: 2, maximumFractionDigits: 2 };
    return (

        <div className="progress-section">
            <h3>Progress to {nextBadge}</h3>
            <div className="progress-bar-container">
                <div className="progress-bar">
                    <div
                        className="progress-fill"
                        style={{ width: `${Math.min(progress, 100)}%` }}
                    ></div>
                </div>
                <div className="progress-text">
                    <span>₦{current?.toLocaleString(undefined, currencyFormat)} / ₦{target?.toLocaleString(undefined, currencyFormat)}</span>
                </div>
            </div>
            <p className="remaining-text">
                ₦{remaining?.toLocaleString(undefined, currencyFormat)} remaining to unlock {nextBadge}
            </p>
        </div>
    );
};

export default ProgressBar;