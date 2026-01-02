// Achievement system
const achievements = {
  perfect_score: {
    name: "Perfect Score",
    description: "Score 100% on any quiz",
    icon: "bi-trophy-fill",
    color: "gold"
  },
  fast_learner: {
    name: "Fast Learner",
    description: "Complete a course in under 1 week",
    icon: "bi-lightning-fill",
    color: "orange"
  },
  marathon_learner: {
    name: "Marathon Learner",
    description: "Spend 10+ hours learning",
    icon: "bi-hourglass-split",
    color: "purple"
  },
  consistency: {
    name: "Consistency",
    description: "Learn for 7 consecutive days",
    icon: "bi-calendar-check",
    color: "green"
  },
  early_bird: {
    name: "Early Bird",
    description: "Complete a course before deadline",
    icon: "bi-alarm",
    color: "blue"
  }
};

function checkAndAwardAchievements(userId, courseId, score, timeSpent) {
  const userAchievements = JSON.parse(localStorage.getItem('userAchievements')) || [];
  
  // Check for perfect score
  if (score === 100 && !userAchievements.some(a => a.type === 'perfect_score' && a.courseId === courseId)) {
    awardAchievement('perfect_score', courseId);
  }
  
  // Check for fast learner (less than 1 week)
  const enrolledDate = localStorage.getItem(`enrolled_${courseId}`);
  if (enrolledDate) {
    const daysSinceEnrolled = (Date.now() - new Date(enrolledDate)) / (1000 * 60 * 60 * 24);
    if (daysSinceEnrolled < 7 && !userAchievements.some(a => a.type === 'fast_learner')) {
      awardAchievement('fast_learner', courseId);
    }
  }
  
  // Check for time spent
  const totalTime = JSON.parse(localStorage.getItem('totalLearningTime')) || 0;
  if (totalTime + timeSpent >= 600 && !userAchievements.some(a => a.type === 'marathon_learner')) {
    awardAchievement('marathon_learner');
  }
  
  // Check streak
  const streak = JSON.parse(localStorage.getItem('learningStreak')) || 0;
  if (streak >= 7 && !userAchievements.some(a => a.type === 'consistency')) {
    awardAchievement('consistency');
  }
}

function awardAchievement(type, courseId = null) {
  const achievement = achievements[type];
  const achievementData = {
    type: type,
    name: achievement.name,
    description: achievement.description,
    icon: achievement.icon,
    color: achievement.color,
    awardedAt: new Date().toISOString(),
    courseId: courseId
  };
  
  // Save to localStorage
  const userAchievements = JSON.parse(localStorage.getItem('userAchievements')) || [];
  userAchievements.push(achievementData);
  localStorage.setItem('userAchievements', JSON.stringify(userAchievements));
  
  // Show notification
  showAchievementNotification(achievementData);
  
  return achievementData;
}

function showAchievementNotification(achievement) {
  const notification = document.createElement('div');
  notification.className = 'achievement-notification';
  notification.innerHTML = `
    <div class="achievement-card">
      <div class="achievement-icon" style="color: ${achievement.color}">
        <i class="bi ${achievement.icon}"></i>
      </div>
      <div class="achievement-content">
        <h6>New Achievement Unlocked!</h6>
        <strong>${achievement.name}</strong>
        <p class="mb-0 small">${achievement.description}</p>
      </div>
    </div>
  `;
  
  document.body.appendChild(notification);
  
  // Auto-remove after 5 seconds
  setTimeout(() => {
    notification.remove();
  }, 5000);
}