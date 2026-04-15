# Homelink - DevSecOps PHP App on AWS

## Overview
A simple PHP web application featuring user authentication and basic CRUD operations, built as a DevSecOps-focused demo of a modern CI/CD pipeline on AWS. 

It showcases security checks on pull requests (secret scanning, SAST, and dependency scanning) and an automated deployment workflow to an EC2-hosted environment.

--- 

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

- **Why I used OIDC instead of storing credentials**
Storing long-lived AWS access keys in GitHub Secrets is a common approach, but it introduces unnecessary risk, if those credentials were ever leaked, they could be exploited indefinitely. 

  By using OIDC, GitHub Actions can exchange a short-lived token for temporary AWS credentials at runtime, with no static keys stored anywhere. Even if a token were somehow exposed, it would be useless within minutes.

- **Why I used codeDeploy**

  I chose CodeDeploy primarily because it provides **deployment auditability** and **built-in rollback** capabilities out of the box.


--- 

## Challenges & How I Solved Them

- **CodeDeploy Permission Issues (Least Privilege)**

  I intentionally started with very strict least-privilege permissions on the IAM role. This caused several deployment failures from CodeDeploy. 
  
   I resolved the issues by carefully reading the error messages, identifying exactly which permissions were missing (mainly S3 and CodeDeploy actions), and adding only the minimum required permissions.

--- 

## Github Actions Pipeline & Repo Configuration
To ensure the Terraform committed to `main` contains **no secrets** and avoids common **misconfigurations**, I implemented a CI pipeline that runs **Gitleaks** for secret scanning and **tfsec** for Terraform security/configuration checks.

As part of the repository configuration, I set up **branch protection** on `main`, enforced **pull requests** for all merges, and required **GitHub Actions checks** to pass before changes can be merged.

--- 

## What I'd improve next
- Write unit tests for the application and add them as a required pipeline step before deployment
- Implement DAST scanning using OWASP ZAP against the live dev environment to catch runtime vulnerabilities that static analysis can't detect

--- 

## Tech Stack
PHP, MYSQL, Codeignter, HTML, CSS