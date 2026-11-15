import styles from './GlowButton.module.css';

export default function GlowButton({ children, className = '', ...props }) {
  return (
    <button className={`${styles.glowButton} ${className}`} {...props}>
      {children}
    </button>
  );
}
