# DevSecOps PHP Application on AWS

## Overview
This project is a full end-to-end demonstration of a secure, production-style PHP application deployed on AWS. 

It features a fully automated CI/CD pipeline with security scanning at every stage, and automatic deployments to EC2 via AWS CodeDeploy.
 
The application includes user authentication, full CRUD functionality, and a simple front end showcasing a selection of projects.
 
All infrastructure is provisioned using Terraform, including a custom VPC, public and private subnets, and a MySQL database hosted on RDS. The EC2 instance is bootstrapped via a custom user data script that configures the PHP server and securely injects sensitive configuration values into the application environment at startup.
 
## Security
 
Security was the primary focus throughout this project. Key measures include:
 
- **Network controls** — properly configured Security Groups and NACLs across all subnets
- **Zero secrets in code** — no sensitive data exists in the Terraform configuration, application code, or user data script
- **GitHub Deploy Keys** — used for secure, read-only repository access during deployment
- **AWS Secrets Manager** — database credentials and other secrets are stored and retrieved securely at runtime
- **AWS OIDC** — GitHub Actions authenticates with AWS using short-lived tokens, with no static credentials stored anywhere

--- 

## Architecture

```mermaid
graph TB
    Internet["Internet"]
    IGW["Internet Gateway"]
    SM["Secrets Manager"]
    S3["S3 Bucket"]
    IAM["IAM Role - Least Privilege"]

    subgraph VPC["VPC 10.0.0.0/16"]
        subgraph PublicSubnet["Public Subnet"]
            EC2["EC2 Instance Apache + PHP + PHP-FPM"]
            SG_EC2["EC2 Security Group"]
        end

        subgraph PrivateSubnet["Private Subnet"]
            RDS["RDS MySQL"]
            SG_RDS["RDS Security Group port 3306 from EC2 SG only"]
        end
    end

    Internet --> IGW
    IGW --> EC2
    EC2 --- SG_EC2
    SG_EC2 -->|MySQL 3306| SG_RDS
    SG_RDS --- RDS
    IAM --> EC2
    EC2 --> SM
    EC2 --> S3
```

## CI/CD Pipeline

```mermaid
flowchart TD
    DEV[Developer Pushes Code] --> PR[Pull Request Opened]
    PR --> SCAN[Security Scanning Triggered]

    subgraph security[Security Scanning Stage]
        GL[Gitleaks - Secret Scanning]
        SG[Semgrep - SAST]
        SCA[SCA - Composer]
        DB[Dependabot - Dependencies]
    end

    SCAN --> GL
    SCAN --> SG
    SCAN --> DB
    SCAN --> SCA

    GL --> CHK{All Checks Passed?}
    SG --> CHK
    DB --> CHK

    CHK -->|No| BLOCK[PR Blocked]
    CHK -->|Yes| MERGE[Review and Merge to main]

    MERGE --> WF[Deployment Workflow Triggered]

    subgraph deploy[Deployment Stage - main branch only]
        OIDC[OIDC Auth with AWS]
        ROLE[Assume IAM DevOps Role]
        CD[Trigger CodeDeploy]
        S3UP[Zip and Upload to S3]
        EC2D[Deploy to EC2]
        RESTART[Restart Apache and PHP-FPM]
    end

    WF --> OIDC
    OIDC --> ROLE
    ROLE --> CD
    CD --> S3UP
    S3UP --> EC2D
    EC2D --> RESTART
    RESTART --> LIVE[Live Application Updated]
```

--- 

## Key Decisions
- **Why I used user-data instead of CodeDeploy for initial bootstrapping** 
CodeIgniter requires an `.env` file containing the database credentials and base URL before the application can run. Rather than storing any credentials in the repository or codebase, I opted to handle the initial server setup via a user data script. 

  This allows the instance to copy the example `.env` file at launch and replace the placeholders with the correct values pulled from AWS Secrets Manager at runtime, ensuring no credentials are ever committed or exposed.

- **Why I chose Secrets Manager over Parameter Store** 
Although Parameter Store would have been sufficient, I chose Secrets Manager because it was the better fit for sensitive credentials. 

  It provides automatic encryption via AWS KMS out of the box, and crucially, supports automatic secret rotation, meaning credentials can be cycled on a schedule without any manual intervention or application downtime.

- **Why I used OIDC instead of storing credentials**
Storing long-lived AWS access keys in GitHub Secrets is a common approach, but it introduces unnecessary risk, if those credentials were ever leaked, they could be exploited indefinitely. 

  By using OIDC, GitHub Actions can exchange a short-lived token for temporary AWS credentials at runtime, with no static keys stored anywhere. Even if a token were somehow exposed, it would be useless within minutes.

- **Why I used a deployment key instead of a personal access token**
I chose a deploy key because it felt like the more appropriate tool for the job. A deploy key is attached directly to a single repository and can be set to read-only, so the EC2 instance can clone the code it needs and nothing else. 

  A PAT can also be scoped with fine-grained permissions, but it is still tied to a personal GitHub account — if that account were removed or suspended, the token would stop working. A deploy key lives at the repository level, keeping machine access separate from any individual user.

--- 

## Challenges & How I Solved Them
- **PHP Dependency Installation Issues**
  I ran into several problems when trying to install PHP dependencies with Composer inside the user-data script. After researching, I discovered that Composer behaves differently when run non-interactively (as root via user-data). 
  
    I had to set the correct environment variables and permissions so Composer could install packages successfully without user input.

- **CodeDeploy Permission Issues (Least Privilege)**
  I intentionally started with very strict least-privilege permissions on the IAM role. This caused several deployment failures from CodeDeploy. 
  
    I resolved the issues by carefully reading the error messages, identifying exactly which permissions were missing (mainly S3 and CodeDeploy actions), and adding only the minimum required permissions.

- **User-Data Script Errors (String Replacement Issue)**
  
  In the user-data script, I used `sed` to replace placeholders in the `.env` file with the actual database credentials pulled from Secrets Manager. 
  
  This broke when the password contained special characters (like `$`, `&`, `/`, etc.), causing the string replacement to fail and leaving incorrect credentials in the `.env` file.

  I debugged the issue by SSHing into the instance and checking the `/var/log/cloud-init-output.log` file. Once I identified the problem, I replaced the `sed` command with a safer Python one-liner that properly handles special characters.

--- 

## Tech Stack
PHP, MYSQL, Codeignter, Bash, Python, Linux, HCL