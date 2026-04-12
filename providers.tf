provider "aws" {
  region = var.aws_region

  default_tags {
    tags = {
      Environment = "Development"
      Project     = "Public-Private-Project-Terraform"
      Managed_By  = "Terraform"
    }
  }
}