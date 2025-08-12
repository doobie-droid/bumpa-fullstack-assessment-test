import React, { useState, useEffect } from 'react';
import { useAuth } from '../contexts/AuthContext';
import ApiService from '../services/api';
import LoginModal from './LoginModal';
import AchievementCard from './AchievementCard';
import BadgeDisplay from './BadgeDisplay';
import ProgressBar from './ProgressBar';
import '../styles/Dashboard.css';

const Dashboard = () => {
    const { user, logout, isAuthenticated } = useAuth();
    const [userData, setUserData] = useState(null);
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState(null);
    const [showLoginModal, setShowLoginModal] = useState(false);

    const fetchUserData = async () => {
        if (!isAuthenticated) return;

        try {
            setLoading(true);
            const data = await ApiService.getUserAchievements(user.id);
            setUserData(data);
            setError(null);
        } catch (err) {
            console.log("This is the error")
            console.log(err)
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const handleSimulatePurchase = async () => {
        if (!isAuthenticated) {
            setShowLoginModal(true);
            return;
        }

        try {
            await ApiService.simulatePurchase();
            await fetchUserData();
        } catch (err) {
            setError(err.message);
        }
    };

    const handleLogout = async () => {
        await logout();
        setUserData(null);
    };

    useEffect(() => {
        if (isAuthenticated) {

            fetchUserData();
        }
        console.log("use effect")

    }, [isAuthenticated]);

    return (
        <div className="dashboard">
            <header className="dashboard-header">
                <div className="header-content">
                    <h1>🎉 Your Loyalty Dashboard</h1>
                    <p>Track your achievements and unlock exclusive rewards!</p>

                    {isAuthenticated ? (
                        <div className="user-info">
                            <span>Welcome back, {user?.name}! 👋</span>
                            <button onClick={handleLogout} className="logout-btn">
                                Logout
                            </button>
                        </div>
                    ) : (
                        <div className="auth-prompt">
                            <p>Please login to view your achievements</p>
                            <button
                                onClick={() => setShowLoginModal(true)}
                                className="login-prompt-btn"
                            >
                                Login / Register
                            </button>
                        </div>
                    )}
                </div>
            </header>

            {!isAuthenticated ? (
                <div className="unauthenticated-content">
                    <div className="auth-card">
                        <h2>🏆 Join Our Loyalty Program</h2>
                        <p>Sign up today and start earning rewards on every purchase!</p>
                        <ul className="benefits-list">
                            <li>🎯 Unlock exciting achievements</li>
                            <li>🥇 Progress through badge levels</li>
                            <li>💰 Earn cashback rewards</li>
                            <li>🎁 Get exclusive member benefits</li>
                        </ul>
                        <button
                            onClick={() => setShowLoginModal(true)}
                            className="cta-btn"
                        >
                            Get Started Now
                        </button>
                    </div>
                </div>
            ) : loading ? (
                <div className="dashboard-loading">
                    <div className="loading-spinner"></div>
                    <p>Loading your achievements...</p>
                </div>
            ) : error ? (
                <div className="dashboard-error">
                    <h2>Oops! Something went wrong</h2>
                    <p>{error}</p>
                    <button onClick={fetchUserData} className="retry-btn">
                        Try Again
                    </button>
                </div>
            ) : (
                <div className="dashboard-content">
                    <div className="dashboard-grid">
                        <section className="badge-section">
                            <BadgeDisplay
                                currentBadge={userData?.current_badge}
                                nextBadge={userData?.next_badge}
                                currentIcon={userData?.user_stats.current_badge_icon}
                                nextIcon={userData?.user_stats.next_badge_icon}
                            />

                            <ProgressBar
                                current={userData?.user_stats.total_spent}
                                target={
                                    Number(userData?.user_stats?.total_spent || 0) +
                                    Number(userData?.remaining_to_unlock_next_badge || 0)
                                }
                                remaining={userData?.remaining_to_unlock_next_badge}
                                nextBadge={userData?.next_badge}
                            />
                        </section>

                        <section className="achievements-section">
                            <h2>🏆 Your Achievements</h2>

                            {userData?.unlocked_achievements.length > 0 ? (
                                <div className="achievements-grid">
                                    {userData?.unlocked_achievements.map((achievement, index) => (
                                        <AchievementCard
                                            key={index}
                                            title={achievement}
                                            unlocked={true}
                                        />
                                    ))}
                                </div>
                            ) : (
                                <p className="no-achievements">
                                    No achievements unlocked yet. Start shopping to earn your first achievement!
                                </p>
                            )}

                            <h3>🎯 Next Available Achievements</h3>
                            {userData?.next_available_achievements.length > 0 ? (
                                <div className="achievements-grid">
                                    {userData?.next_available_achievements.slice(0, 3).map((achievement, index) => (
                                        <AchievementCard
                                            key={index}
                                            title={achievement}
                                            unlocked={false}
                                        />
                                    ))}
                                </div>
                            ) : (
                                <p className="all-unlocked">
                                    🎉 Congratulations! You've unlocked all available achievements!
                                </p>
                            )}
                        </section>

                        <section className="stats-section">
                            <h2>📊 Your Stats</h2>
                            <div className="stats-grid">
                                <div className="stat-card">
                                    <span className="stat-value">₦{userData?.user_stats.total_spent.toLocaleString()}</span>
                                    <span className="stat-label">Total Spent</span>
                                </div>
                                <div className="stat-card">
                                    <span className="stat-value">{userData?.user_stats.purchase_count}</span>
                                    <span className="stat-label">Purchases Made</span>
                                </div>
                                <div className="stat-card">
                                    <span className="stat-value">{userData?.unlocked_achievements.length}</span>
                                    <span className="stat-label">Achievements Unlocked</span>
                                </div>
                            </div>
                        </section>
                    </div>

                    <div className="dashboard-actions">
                        <button
                            onClick={handleSimulatePurchase}
                            className="simulate-purchase-btn"
                        >
                            🛒 Simulate Purchase
                        </button>
                    </div>
                </div>
            )}

            <LoginModal
                isOpen={showLoginModal}
                onClose={() => setShowLoginModal(false)}
            />
        </div>
    );
};

export default Dashboard;