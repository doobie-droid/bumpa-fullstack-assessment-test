import React, { useState, useEffect } from 'react';
import ApiService from '../services/api';
import AchievementCard from './AchievementCard';
import BadgeDisplay from './BadgeDisplay';
import ProgressBar from './ProgressBar';
import '../styles/Dashboard.css';

const Dashboard = () => {
    const [userData, setUserData] = useState(null);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);
    const userId = "01989f67-b90c-7303-a09e-0ec66f5d56eb";

    const fetchUserData = async () => {
        try {
            setLoading(true);
            const data = await ApiService.getUserAchievements(userId);
            setUserData(data);
            setError(null);
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const handleSimulatePurchase = async () => {
        try {
            await ApiService.simulatePurchase(userId);
            await fetchUserData();
        } catch (err) {
            setError(err.message);
        }
    };

    useEffect(() => {
        fetchUserData();
    }, []);

    if (loading) {
        return (
            <div className="dashboard-loading">
                <div className="loading-spinner"></div>
                <p>Loading your achievements...</p>
            </div>
        );
    }

    if (error) {
        return (
            <div className="dashboard-error">
                <h2>Oops! Something went wrong</h2>
                <p>{error}</p>
                <button onClick={fetchUserData} className="retry-btn">
                    Try Again
                </button>
            </div>
        );
    }

    return (
        <div className="dashboard">
            <header className="dashboard-header">
                <h1>🎉 Your Loyalty Dashboard</h1>
                <p>Track your achievements and unlock exclusive rewards!</p>
            </header>

            <div className="dashboard-content">
                <div className="dashboard-grid">
                    {/* Current Badge Section */}
                    <section className="badge-section">
                        <BadgeDisplay
                            currentBadge={userData.current_badge}
                            nextBadge={userData.next_badge}
                            currentIcon={userData.user_stats.current_badge_icon}
                            nextIcon={userData.user_stats.next_badge_icon}
                        />


                        <ProgressBar
                            current={userData.user_stats.total_spent}
                            target={userData.user_stats.total_spent + userData.remaining_to_unlock_next_badge}
                            remaining={userData.remaining_to_unlock_next_badge}
                            nextBadge={userData.next_badge}
                        />
                    </section>

                    {/* Achievements Section */}
                    <section className="achievements-section">
                        <h2>🏆 Your Achievements</h2>

                        {userData.unlocked_achievements.length > 0 ? (
                            <div className="achievements-grid">
                                {userData.unlocked_achievements.map((achievement, index) => (
                                    <AchievementCard
                                        key={index}
                                        title={achievement}
                                        unlocked={true}
                                    />
                                ))}
                            </div>
                        ) : (
                            <p className="no-achievements">No achievements unlocked yet. Start shopping to earn your first achievement!</p>
                        )}

                        <h3>🎯 Next Available Achievements</h3>
                        {userData.next_available_achievements.length > 0 ? (
                            <div className="achievements-grid">
                                {userData.next_available_achievements.slice(0, 3).map((achievement, index) => (
                                    <AchievementCard
                                        key={index}
                                        title={achievement}
                                        unlocked={false}
                                    />
                                ))}
                            </div>
                        ) : (
                            <p className="all-unlocked">🎉 Congratulations! You've unlocked all available achievements!</p>
                        )}
                    </section>

                    {/* Stats Section */}
                    <section className="stats-section">
                        <h2>📊 Your Stats</h2>
                        <div className="stats-grid">
                            <div className="stat-card">
                                <span className="stat-value">₦{userData.user_stats.total_spent.toLocaleString()}</span>
                                <span className="stat-label">Total Spent</span>
                            </div>
                            <div className="stat-card">
                                <span className="stat-value">{userData.user_stats.purchase_count}</span>
                                <span className="stat-label">Purchases Made</span>
                            </div>
                            <div className="stat-card">
                                <span className="stat-value">{userData.unlocked_achievements.length}</span>
                                <span className="stat-label">Achievements Unlocked</span>
                            </div>
                        </div>
                    </section>
                </div>

                {/* Action Button */}
                <div className="dashboard-actions">
                    <button
                        onClick={handleSimulatePurchase}
                        className="simulate-purchase-btn"
                    >
                        🛒 Simulate Purchase (For Testing)
                    </button>
                </div>
            </div>
        </div>
    );
};

export default Dashboard;